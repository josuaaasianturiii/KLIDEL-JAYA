<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_protected_patient_routes(): void
    {
        $this->get(route('patient.dashboard'))->assertRedirect(route('login'));
        $this->get(route('calendar'))->assertRedirect(route('login'));
        $this->get(route('rekam-medis'))->assertRedirect(route('login'));

        $this->getJson(route('appointment.status'))->assertUnauthorized();
        $this->postJson(route('booking.store'), [])->assertUnauthorized();
        $this->postJson(route('payment.process'), [])->assertUnauthorized();
    }

    public function test_patient_cannot_pay_another_patients_booking(): void
    {
        $userA = User::factory()->create(['role' => 'user']);
        $userB = User::factory()->create(['role' => 'user']);

        $poli = Poli::create(['slug' => 'Umum', 'nama_poli' => 'Poli Umum', 'name_en' => 'General']);
        $doctor = Doctor::create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'Dr. Test',
            'spesialisasi' => 'Umum',
            'price_num' => 150000,
        ]);

        $patientA = Patient::create([
            'user_id' => $userA->id,
            'full_name' => $userA->name,
            'mrn' => '#GM-1001',
            'phone' => '0811111111',
        ]);

        $bookingA = Booking::create([
            'booking_code' => 'BK-SEC-001',
            'patient_id' => $patientA->id,
            'doctor_id' => $doctor->id,
            'booking_date' => now()->toDateString(),
            'booking_time' => '10:00',
            'status' => 'completed',
            'total_amount' => 150000,
            'payment_status' => 'unpaid',
        ]);

        $response = $this->actingAs($userB)->postJson(route('payment.process'), [
            'booking_id' => $bookingA->id,
            'payment_method' => 'cash',
        ]);

        $response->assertForbidden();
    }

    public function test_payment_ignores_tampered_client_amount_and_uses_server_total(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $poli = Poli::create(['slug' => 'Umum', 'nama_poli' => 'Poli Umum', 'name_en' => 'General']);
        $doctor = Doctor::create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'Dr. Test',
            'spesialisasi' => 'Umum',
            'price_num' => 250000,
        ]);

        $patient = Patient::create([
            'user_id' => $user->id,
            'full_name' => $user->name,
            'mrn' => '#GM-1002',
            'phone' => '0822222222',
        ]);

        $booking = Booking::create([
            'booking_code' => 'BK-SEC-002',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'booking_date' => now()->toDateString(),
            'booking_time' => '11:00',
            'status' => 'completed',
            'total_amount' => 250000,
            'payment_status' => 'unpaid',
        ]);

        // Patient cannot self-confirm payment
        $this->actingAs($user)->postJson(route('payment.process'), [
            'booking_id' => $booking->id,
            'amount' => 1,
            'payment_method' => 'cash',
        ])->assertForbidden();

        // Admin confirms payment and server ignores tampered client amount
        $response = $this->actingAs($admin)->postJson(route('payment.process'), [
            'booking_id' => $booking->id,
            'amount' => 1,
            'payment_method' => 'cash',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'amount' => 250000,
        ]);
    }

    public function test_unlinked_doctor_account_gets_forbidden_instead_of_fallback_doctor(): void
    {
        $poli = Poli::create(['slug' => 'Umum', 'nama_poli' => 'Poli Umum', 'name_en' => 'General']);
        Doctor::create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'Dr. Lain',
            'spesialisasi' => 'Umum',
            'price_num' => 150000,
        ]);

        $unlinkedDoctor = User::factory()->create([
            'name' => 'Dokter Tidak Terhubung',
            'email' => 'unlinked-xyz@aihealth.com',
            'role' => 'doctor',
        ]);

        $this->actingAs($unlinkedDoctor)->get(route('doctor.dashboard'))->assertForbidden();
    }
}
