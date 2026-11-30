<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Obat;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_apoteker_cannot_deduct_stock_twice_for_completed_prescription(): void
    {
        $apoteker = User::factory()->create(['role' => 'apoteker']);
        $poli = Poli::create(['slug' => 'Umum', 'nama_poli' => 'Poli Umum', 'name_en' => 'General']);
        $doctor = Doctor::create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'Dr. Test',
            'spesialisasi' => 'Umum',
            'price_num' => 150000,
        ]);
        $patient = Patient::create(['full_name' => 'Pasien Uji', 'mrn' => '#GM-2001', 'phone' => '08123456']);
        $obat = Obat::create([
            'kode_obat' => 'OBT-001',
            'nama_obat' => 'Paracetamol 500mg',
            'kategori' => 'Analgesik',
            'satuan' => 'Tablet',
            'harga' => 5000,
            'stok' => 50,
            'is_active' => true,
        ]);

        $booking = Booking::create([
            'booking_code' => 'BK-INT-001',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'booking_date' => now()->toDateString(),
            'booking_time' => '10:00',
            'status' => 'completed',
            'total_amount' => 200000,
        ]);

        MedicalRecord::create([
            'booking_id' => $booking->id,
            'subjective' => 'Demam',
            'objective' => [],
            'assessmen' => ['primary_diagnosis' => 'Febris'],
            'plan' => [
                'prescription_status' => 'sedang_diracik',
                'medications' => [
                    ['kode_obat' => 'OBT-001', 'name' => 'Paracetamol 500mg', 'quantity' => 10],
                ],
            ],
        ]);

        $this->actingAs($apoteker)->postJson(route('apoteker.resep.selesai', $booking->id))
            ->assertOk();
        $this->assertEquals(40, $obat->fresh()->stok);

        // Second call must be rejected and NOT deduct stock again
        $this->actingAs($apoteker)->postJson(route('apoteker.resep.selesai', $booking->id))
            ->assertStatus(409);
        $this->assertEquals(40, $obat->fresh()->stok);
    }

    public function test_apoteker_cannot_complete_prescription_when_stock_is_insufficient(): void
    {
        $apoteker = User::factory()->create(['role' => 'apoteker']);
        $poli = Poli::create(['slug' => 'Umum', 'nama_poli' => 'Poli Umum', 'name_en' => 'General']);
        $doctor = Doctor::create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'Dr. Test',
            'spesialisasi' => 'Umum',
            'price_num' => 150000,
        ]);
        $patient = Patient::create(['full_name' => 'Pasien Uji', 'mrn' => '#GM-2002', 'phone' => '08123457']);
        $obat = Obat::create([
            'kode_obat' => 'OBT-002',
            'nama_obat' => 'Amoxicillin 500mg',
            'kategori' => 'Antibiotik',
            'satuan' => 'Kapsul',
            'harga' => 10000,
            'stok' => 3,
            'is_active' => true,
        ]);

        $booking = Booking::create([
            'booking_code' => 'BK-INT-002',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'booking_date' => now()->toDateString(),
            'booking_time' => '11:00',
            'status' => 'completed',
            'total_amount' => 250000,
        ]);

        $record = MedicalRecord::create([
            'booking_id' => $booking->id,
            'subjective' => 'Infeksi',
            'objective' => [],
            'assessmen' => ['primary_diagnosis' => 'ISPA'],
            'plan' => [
                'prescription_status' => 'sedang_diracik',
                'medications' => [
                    ['kode_obat' => 'OBT-002', 'name' => 'Amoxicillin 500mg', 'quantity' => 10],
                ],
            ],
        ]);

        $this->actingAs($apoteker)->postJson(route('apoteker.resep.selesai', $booking->id))
            ->assertStatus(422);

        $this->assertEquals(3, $obat->fresh()->stok);
        $this->assertSame('sedang_diracik', $record->fresh()->plan['prescription_status']);
    }

    public function test_doctor_cannot_prescribe_medicine_with_insufficient_stock(): void
    {
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $poli = Poli::create(['slug' => 'Umum', 'nama_poli' => 'Poli Umum', 'name_en' => 'General']);
        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'poli_id' => $poli->id,
            'nama_dokter' => 'Dr. Test',
            'spesialisasi' => 'Umum',
            'price_num' => 150000,
        ]);
        $patient = Patient::create(['full_name' => 'Pasien Uji', 'mrn' => '#GM-2003', 'phone' => '08123458']);
        Obat::create([
            'kode_obat' => 'OBT-003',
            'nama_obat' => 'Cetirizine 10mg',
            'kategori' => 'Antihistamin',
            'satuan' => 'Tablet',
            'harga' => 8000,
            'stok' => 0,
            'is_active' => true,
        ]);

        $booking = Booking::create([
            'booking_code' => 'BK-INT-003',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'booking_date' => now()->toDateString(),
            'booking_time' => '12:00',
            'status' => 'in_progress',
            'total_amount' => 150000,
        ]);
        $queue = Queue::create([
            'booking_id' => $booking->id,
            'queue_number' => 'A-01',
            'queue_date' => now()->toDateString(),
            'time_slot' => '12:00',
            'status' => 'in_progress',
        ]);

        $queueKey = 'Q-'.str_pad((string) $queue->id, 3, '0', STR_PAD_LEFT);

        $response = $this->actingAs($doctorUser)->postJson(route('doctor.saveSoap', $queueKey), [
            'subjective' => 'Gatal-gatal',
            'primary_diagnosis' => 'Urtikaria',
            'service_decision' => 'with_medicine',
            'medications_json' => json_encode([
                ['kode_obat' => 'OBT-003', 'name' => 'Cetirizine 10mg', 'quantity' => 5],
            ]),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['medications_json']);
    }
}
