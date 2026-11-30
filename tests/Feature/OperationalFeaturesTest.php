<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Queue;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationalFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_register_and_gets_linked_patient_record(): void
    {
        $this->get(route('register'))->assertOk()->assertSee('Daftar Akun Pasien');

        $response = $this->post(route('register.post'), [
            'name' => 'Andi Wijaya',
            'email' => 'andi.wijaya@example.com',
            'phone' => '081234567899',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('patient.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'andi.wijaya@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('user', $user->role);

        $this->assertDatabaseHas('patients', [
            'user_id' => $user->id,
            'full_name' => 'Andi Wijaya',
            'phone' => '081234567899',
        ]);
    }

    public function test_patient_can_reschedule_own_booking_and_updates_queue(): void
    {
        $user = User::factory()->create(['role' => 'user', 'phone' => '0812000111']);
        $poli = Poli::create(['slug' => 'Umum', 'nama_poli' => 'Poli Umum', 'name_en' => 'General']);
        $doctor = Doctor::create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'Dr. Test',
            'spesialisasi' => 'Umum',
            'price_num' => 150000,
        ]);

        $nextMonday = Carbon::now()->next(Carbon::MONDAY)->toDateString();
        Schedule::create([
            'doctor_id' => $doctor->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '21:00',
            'kuota' => 20,
        ]);

        $patient = Patient::create([
            'user_id' => $user->id,
            'full_name' => $user->name,
            'mrn' => '#GM-3001',
            'phone' => '0812000111',
        ]);

        $booking = Booking::create([
            'booking_code' => 'BK-RES-001',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'booking_date' => $nextMonday,
            'booking_time' => '10:00',
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '11:00:00',
            'status' => 'confirmed',
            'total_amount' => 150000,
        ]);
        $queue = Queue::create([
            'booking_id' => $booking->id,
            'queue_number' => 'A-01',
            'queue_date' => $nextMonday,
            'time_slot' => '10:00',
            'status' => 'waiting',
        ]);

        $response = $this->actingAs($user)->postJson(route('booking.reschedule', $booking->id), [
            'booking_date' => $nextMonday,
            'booking_time' => '14:00',
        ]);

        $response->assertOk()->assertJsonPath('success', true);
        $this->assertSame('14:00:00', $booking->fresh()->jam_mulai);
        $this->assertSame('14:00', $queue->fresh()->time_slot);
    }

    public function test_doctor_and_apoteker_summary_endpoints_return_counts(): void
    {
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $apotekerUser = User::factory()->create(['role' => 'apoteker']);
        $poli = Poli::create(['slug' => 'Umum', 'nama_poli' => 'Poli Umum', 'name_en' => 'General']);
        Doctor::create([
            'user_id' => $doctorUser->id,
            'poli_id' => $poli->id,
            'nama_dokter' => 'Dr. Summary',
            'spesialisasi' => 'Umum',
            'price_num' => 150000,
        ]);

        $this->actingAs($doctorUser)
            ->getJson(route('doctor.queueSummary'))
            ->assertOk()
            ->assertJsonStructure(['total_count', 'waiting_count', 'in_progress_count']);

        $this->actingAs($apotekerUser)
            ->getJson(route('apoteker.orderSummary'))
            ->assertOk()
            ->assertJsonStructure(['total_count', 'perlu_count', 'diracik_count']);
    }
}
