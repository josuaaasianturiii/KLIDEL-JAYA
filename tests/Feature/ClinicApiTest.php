<?php

namespace Tests\Feature;

use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed');
    }

    public function test_health_polis_and_doctors_api_endpoints(): void
    {
        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonStructure(['status', 'service', 'timestamp', 'summary' => ['polis_count', 'doctors_count', 'today_queues_count']]);

        $this->getJson('/api/v1/polis')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(3, 'data');

        $this->getJson('/api/v1/doctors')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(3, 'data');
    }

    public function test_booking_and_today_queue_api_workflow(): void
    {
        $doctor = Doctor::first();

        // H+1 must be rejected (minimum H-3 for hourly)
        $this->postJson('/api/v1/bookings', [
            'patient_name' => 'API Test H+1',
            'phone' => '081234567890',
            'symptoms' => 'Nyeri dada',
            'doctor_id' => $doctor->id,
            'booking_date' => Carbon::today()->addDay()->toDateString(),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['booking_date']);

        // Today (H-0) creates clinic queue booking
        $createRes = $this->postJson('/api/v1/bookings', [
            'patient_name' => 'API Pasien Hari Ini',
            'phone' => '081234567890',
            'symptoms' => 'Migrain berat',
            'doctor_id' => $doctor->id,
            'booking_date' => Carbon::today()->toDateString(),
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.booking_time', 'Antrean Klinik');

        $bookingCode = $createRes->json('data.booking_code');

        $this->getJson("/api/v1/bookings/{$bookingCode}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.patient_name', 'API Pasien Hari Ini');

        $this->getJson('/api/v1/queues/today')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['success', 'date', 'counts', 'data']);
    }

    public function test_icd10_search_api_returns_matching_diagnosis_codes(): void
    {
        $this->getJson('/api/v1/icd10/search?q=migrain')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['code' => 'G43.1']);
    }

    public function test_wilayah_indonesia_api_endpoints_return_cascading_regions(): void
    {
        $this->getJson('/api/v1/wilayah/provinces')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['name' => 'DKI JAKARTA']);

        $this->getJson('/api/v1/wilayah/regencies/31')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['name' => 'KOTA JAKARTA SELATAN']);

        $this->getJson('/api/v1/wilayah/districts/3171')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson('/api/v1/wilayah/villages/3171010')
            ->assertOk()
            ->assertJsonPath('success', true);
    }
}
