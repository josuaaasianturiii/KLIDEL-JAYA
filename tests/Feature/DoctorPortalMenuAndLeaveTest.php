<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\DoctorLeave;
use App\Models\Queue;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorPortalMenuAndLeaveTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed');
    }

    public function test_doctor_portal_displays_all_five_menus(): void
    {
        $doctor = Doctor::with('user')->firstOrFail();

        $response = $this->actingAs($doctor->user)->get(route('doctor.dashboard'));

        $response->assertOk();
        $response->assertSee('Pemeriksaan');
        $response->assertSee('Riwayat Pasien');
        $response->assertSee('Jadwal &amp; Kalender', false);
        $response->assertSee('Izin Praktik');
        $response->assertSee('Statistik Medis');
        $response->assertSee('Profil Saya');
        $response->assertSee('doc-section-exam');
        $response->assertSee('doc-section-patients');
        $response->assertSee('doc-section-schedule');
        $response->assertSee('doc-section-leave');
        $response->assertSee('doc-section-stats');
    }

    public function test_doctor_can_create_and_cancel_leave_and_other_doctor_cannot_cancel(): void
    {
        $doctors = Doctor::with('user')->take(2)->get();
        $this->assertCount(2, $doctors);
        [$doctorOne, $doctorTwo] = [$doctors[0], $doctors[1]];

        $leaveDate = Carbon::today()->addDays(3)->toDateString();

        $storeResponse = $this->actingAs($doctorOne->user)->post(route('doctor.leaves.store'), [
            'leave_date' => $leaveDate,
            'reason' => 'Konferensi Kardiologi',
        ]);

        $storeResponse->assertRedirect(route('doctor.dashboard', ['menu' => 'leave']));
        $leave = DoctorLeave::where('doctor_id', $doctorOne->id)
            ->whereDate('leave_date', $leaveDate)
            ->where('reason', 'Konferensi Kardiologi')
            ->first();
        $this->assertNotNull($leave);

        $otherResponse = $this->actingAs($doctorTwo->user)->delete(route('doctor.leaves.destroy', $leave));
        $otherResponse->assertForbidden();

        $deleteResponse = $this->actingAs($doctorOne->user)->delete(route('doctor.leaves.destroy', $leave));
        $deleteResponse->assertRedirect(route('doctor.dashboard', ['menu' => 'leave']));
        $this->assertDatabaseMissing('doctor_leaves', ['id' => $leave->id]);
    }

    public function test_patient_booking_is_blocked_on_doctor_leave_date_and_allowed_after_cancel(): void
    {
        $doctor = Doctor::with('user')->firstOrFail();
        $patient = User::where('role', 'user')->first() ?? User::factory()->create(['role' => 'user']);
        $leaveDate = Carbon::today()->addDays(3)->toDateString();

        $leave = DoctorLeave::create([
            'doctor_id' => $doctor->id,
            'leave_date' => $leaveDate,
            'reason' => 'Cuti Tahunan',
        ]);

        $calendarResponse = $this->actingAs($patient)->getJson(route('calendar.data', [
            'doctor_id' => $doctor->id,
            'date' => $leaveDate,
        ]));
        $calendarResponse->assertOk()
            ->assertJsonPath("doctor_leaves.{$doctor->id}.reason", 'Cuti Tahunan');

        $payload = [
            'doctor_id' => $doctor->id,
            'booking_date' => $leaveDate,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'patient_name' => 'Pasien Uji Izin',
            'phone' => '081234567899',
            'symptoms' => 'Konsultasi rutin',
        ];

        $webBooking = $this->actingAs($patient)->postJson(route('booking.store'), $payload);
        $webBooking->assertStatus(422)
            ->assertJsonValidationErrors(['doctor_id']);

        $apiBooking = $this->actingAs($patient)->postJson('/api/v1/bookings', $payload);
        $apiBooking->assertStatus(422)
            ->assertJsonValidationErrors(['doctor_id']);

        $leave->delete();

        $allowedBooking = $this->actingAs($patient)->postJson(route('booking.store'), $payload);
        $allowedBooking->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_completed_examination_is_locked_and_renders_readonly_report(): void
    {
        $doctor = Doctor::with('user')->firstOrFail();
        $patientUser = User::where('role', 'user')->first() ?? User::factory()->create(['role' => 'user']);
        $targetDate = Carbon::today()->toDateString();

        $bookingResp = $this->actingAs($patientUser)->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'patient_name' => 'Pasien Selesai Uji',
            'phone' => '081234567890',
            'symptoms' => 'Demam ringan',
        ]);
        $bookingResp->assertOk();

        $queue = Queue::latest('id')->firstOrFail();
        $queueKey = 'Q-'.str_pad((string) $queue->id, 3, '0', STR_PAD_LEFT);

        $this->actingAs($doctor->user)->post(route('doctor.saveSoap', $queueKey), [
            'subjective' => 'Demam 2 hari',
            'primary_diagnosis' => 'ISPA Ringan',
            'service_decision' => 'consultation_only',
            'consultation_fee' => 150000,
        ])->assertRedirect();

        $viewResp = $this->actingAs($doctor->user)->get(route('doctor.dashboard', ['queue_id' => $queueKey]));
        $viewResp->assertOk()
            ->assertSee('Laporan Hasil Pemeriksaan Klinis (Terkunci)')
            ->assertDontSee('ACC Pemeriksaan &amp; Simpan Rekam Medis', false);

        $resubmit = $this->actingAs($doctor->user)->post(route('doctor.saveSoap', $queueKey), [
            'subjective' => 'Ubah paksa',
            'primary_diagnosis' => 'Diagnosis Palsu',
        ]);
        $resubmit->assertRedirect(route('doctor.dashboard', ['queue_id' => $queueKey]))
            ->assertSessionHas('error');
    }
}
