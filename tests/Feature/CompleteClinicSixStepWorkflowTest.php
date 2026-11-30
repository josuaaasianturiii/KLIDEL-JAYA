<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Obat;
use App\Models\Payment;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompleteClinicSixStepWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test the complete 6-step clinic workflow requested by the user:
     * 1. Pasien mengajukan permintaan pertemuan (Booking)
     * 2. Dokter menerima permintaan dan memeriksa pasien (Start Exam)
     * 3. Dokter membuat ACC pemeriksaan (Save SOAP & diagnosis)
     * 4. Rikues daftar obat masuk ke apoteker (Prescription in queue)
     * 5. Apoteker membuat obat (ACC & Selesai serahkan obat, stok berkurang)
     * 6. Semua hasil yang sudah dilakukan masuk ke administrator (Admin sees all results & completes payment)
     * 7. Periksa webnya agar berjalan dengan baik (All assertions pass cleanly)
     */
    public function test_complete_six_step_clinic_workflow_succeeds_end_to_end(): void
    {
        // =========================================================================
        // 1. PASIEN MENGAJUKAN PERMINTAAN PERTEMUAN (BOOKING)
        // =========================================================================
        $doctor = Doctor::where('nama_dokter', 'like', '%Anaya%')->first();
        $this->assertNotNull($doctor);

        $patientUser = User::where('email', 'user@aihealth.com')->first();
        $this->assertNotNull($patientUser);

        $bookingData = [
            'patient_name' => 'Siti Rahmawati',
            'phone' => '0812-7788-9900',
            'symptoms' => 'Demam tinggi dan sakit kepala sebelah kiri berdenyut',
            'duration' => '1 - 3 Hari',
            'severity' => 'Sedang',
            'doctor_id' => $doctor->id,
            'booking_time' => '10:00 AM',
            'notes' => 'Pasien baru konsultasi perdana',
        ];

        $bookingResponse = $this->actingAs($patientUser)->postJson('/booking', $bookingData);
        $bookingResponse->assertOk()
            ->assertJsonPath('success', true);

        $bookingId = $bookingResponse->json('booking.id');
        $bookingCode = $bookingResponse->json('booking.booking_code');
        $this->assertNotNull($bookingId);
        $this->assertNotNull($bookingCode);

        // Verification in database: Booking created with confirmed status & queue waiting
        $this->assertDatabaseHas('bookings', [
            'id' => $bookingId,
            'booking_code' => $bookingCode,
            'status' => 'confirmed',
            'payment_status' => 'unpaid',
        ]);

        $this->assertDatabaseHas('queues', [
            'booking_id' => $bookingId,
            'status' => 'waiting',
        ]);

        // =========================================================================
        // 2. DOKTER MENERIMA PERMINTAAN DAN MEMERIKSA PASIEN
        // =========================================================================
        $doctorUser = User::where('email', 'anaya@aihealth.com')->first() ?: User::where('email', 'dokter@aihealth.com')->first();
        $this->assertNotNull($doctorUser);

        $queue = Queue::where('booking_id', $bookingId)->first();
        $this->assertNotNull($queue);
        $queueKey = 'Q-'.str_pad((string) $queue->id, 3, '0', STR_PAD_LEFT);

        // Dokter memulai pemeriksaan pasien
        $startExamResponse = $this->actingAs($doctorUser)->postJson(route('doctor.queue.start', $queueKey));
        $startExamResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('status', 'in_progress');

        // Verification: Status becomes in_progress
        $this->assertDatabaseHas('queues', [
            'id' => $queue->id,
            'status' => 'in_progress',
        ]);
        $this->assertDatabaseHas('bookings', [
            'id' => $bookingId,
            'status' => 'in_progress',
        ]);

        // =========================================================================
        // 3. DOKTER MEMBUAT ACC PEMERIKSAAN (SOAP & RESEP OBAT)
        // =========================================================================
        $paracetamol = Obat::where('kode_obat', 'PCT-500')->first();
        $this->assertNotNull($paracetamol);
        $initialParacetamolStock = $paracetamol->stok;

        $medications = [
            [
                'obat_id' => $paracetamol->id,
                'kode_obat' => $paracetamol->kode_obat,
                'name' => $paracetamol->nama_obat,
                'satuan' => 'Strip',
                'harga' => 12000,
                'quantity' => 10,
                'dose' => '1 tablet',
                'frequency' => '3x1 sehari sesudah makan',
                'notes' => 'Diminum bila demam atau pusing',
            ],
        ];

        $soapData = [
            'subjective' => 'Pasien mengeluh demam sejak 2 hari disertai nyeri kepala sebelah kiri.',
            'bp' => '120/80',
            'hr' => '82',
            'rr' => '18',
            'temp' => '38.0',
            'spo2' => '99',
            'physical_exam' => 'Faring hiperemis ringan, kesadaran compos mentis.',
            'primary_diagnosis' => 'G43.0 - Migraine without aura',
            'secondary_diagnosis' => 'R50.9 - Demam Akut',
            'clinical_notes' => 'Istirahat cukup dan hindari paparan cahaya berlebih.',
            'medications_json' => json_encode($medications),
            'therapy_plan' => 'Paracetamol 500 mg — 10 Strip · (3x1 sehari sesudah makan)',
            'return_date' => '7 hari ke depan',
            'service_decision' => 'with_medicine',
        ];

        $soapResponse = $this->actingAs($doctorUser)->post(route('doctor.saveSoap', $queueKey), $soapData);
        $soapResponse->assertRedirect();
        $soapResponse->assertSessionHas('success');

        // Verification: Booking completed & Medical record saved with doctor ACC
        $booking = Booking::with('medicalRecord')->find($bookingId);
        $this->assertSame('completed', $booking->status);
        $this->assertNotNull($booking->medicalRecord);
        $this->assertTrue($booking->medicalRecord->plan['doctor_acc']);
        $this->assertSame('perlu_diproses', $booking->medicalRecord->plan['prescription_status']);
        $this->assertCount(1, $booking->medicalRecord->plan['medications']);

        // =========================================================================
        // 4. RIKUES DAFTAR OBAT MASUK KE APOTEKER
        // =========================================================================
        $apotekerUser = User::where('email', 'apoteker@aihealth.com')->first();
        $this->assertNotNull($apotekerUser);

        $apotekerDashboard = $this->actingAs($apotekerUser)->get(route('apoteker.dashboard'));
        $apotekerDashboard->assertOk()
            ->assertSee('Siti Rahmawati')
            ->assertSee($bookingCode)
            ->assertSee('Paracetamol 500 mg')
            ->assertSee('PERLU DIPROSES');

        // =========================================================================
        // 5. APOTEKER MEMBUAT OBAT (ACC & SELESAI SERAHKAN OBAT)
        // =========================================================================
        // 5a. Apoteker ACC resep
        $accResponse = $this->actingAs($apotekerUser)->postJson(route('apoteker.resep.acc', $bookingId));
        $accResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('status', 'sedang_diracik');

        $booking->refresh();
        $this->assertSame('sedang_diracik', $booking->medicalRecord->plan['prescription_status']);

        // 5b. Apoteker menyelesaikan pembuatan & penyerahan obat
        $selesaiResponse = $this->actingAs($apotekerUser)->postJson(route('apoteker.resep.selesai', $bookingId));
        $selesaiResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('status', 'selesai');

        // Verification: Status resep menjadi selesai dan stok obat terpotong
        $booking->refresh();
        $this->assertSame('selesai', $booking->medicalRecord->plan['prescription_status']);

        $paracetamol->refresh();
        $this->assertSame($initialParacetamolStock - 10, $paracetamol->stok);

        // =========================================================================
        // 6. SEMUA HASIL YANG SUDAH DILAKUKAN MASUK KE ADMINISTRATOR
        // =========================================================================
        $adminUser = User::where('email', 'admin@aihealth.com')->first();
        $this->assertNotNull($adminUser);

        $adminDashboard = $this->actingAs($adminUser)->get(route('admin.dashboard'));
        $adminDashboard->assertOk()
            ->assertSee('Semua Hasil Alur Pasien')
            ->assertSee('Siti Rahmawati')
            ->assertSee($bookingCode)
            ->assertSee('Selesai & Di-ACC')
            ->assertSee('Obat Selesai Diserahkan')
            ->assertSee('G43.0 - Migraine without aura')
            ->assertSee('Paracetamol 500 mg');

        // 6b. Admin mengonfirmasi pembayaran lunas di kasir
        $payResponse = $this->actingAs($adminUser)->postJson(route('admin.confirmPayment', $bookingId), [
            'payment_method' => 'cash',
        ]);
        $payResponse->assertOk()
            ->assertJsonPath('success', true);

        // Verification: Payment created in payments table
        $this->assertDatabaseHas('payments', [
            'booking_id' => $bookingId,
            'status' => 'confirmed',
        ]);

        $booking->refresh();
        $this->assertSame('paid', $booking->payment_status);

        // Administrator dashboard now shows the patient as Lunas
        $adminDashboardAfterPay = $this->actingAs($adminUser)->get(route('admin.dashboard'));
        $adminDashboardAfterPay->assertOk()
            ->assertSee('Lunas');
    }
}
