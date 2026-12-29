<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed');
    }

    public function test_non_admin_cannot_access_master_data_pages(): void
    {
        $patient = User::where('role', 'user')->firstOrFail();
        $doctor = User::where('role', 'doctor')->firstOrFail();

        foreach (['admin.polis.index', 'admin.schedules.index', 'admin.patients.index'] as $routeName) {
            auth()->logout();
            $this->get(route($routeName))->assertRedirect(route('login'));
            $this->actingAs($patient)->get(route($routeName))->assertRedirect(route('home'));
            $this->actingAs($doctor)->get(route($routeName))->assertRedirect(route('home'));
        }
    }

    public function test_admin_can_crud_poliklinik_and_cannot_delete_poli_with_doctors(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.polis.index'))
            ->assertOk()
            ->assertSee('Poliklinik')
            ->assertSee('Kardiologi');

        $storeResp = $this->actingAs($admin)->post(route('admin.polis.store'), [
            'nama_poli' => 'Penyakit Dalam',
            'name_en' => 'Internal Medicine',
            'slug' => '',
            'deskripsi' => 'Pelayanan penyakit dalam dewasa.',
        ]);
        $storeResp->assertRedirect(route('admin.polis.index'));

        $poli = Poli::where('nama_poli', 'Penyakit Dalam')->firstOrFail();
        $this->assertSame('InternalMedicine', $poli->slug);

        $this->actingAs($admin)->put(route('admin.polis.update', $poli), [
            'nama_poli' => 'Penyakit Dalam Dewasa',
            'name_en' => 'Internal Medicine',
            'slug' => 'InternalMedicine',
            'deskripsi' => 'Layanan diperbarui.',
        ])->assertRedirect(route('admin.polis.index'));

        $this->assertDatabaseHas('polis', [
            'id' => $poli->id,
            'nama_poli' => 'Penyakit Dalam Dewasa',
        ]);

        // Deleting an unused poli succeeds
        $this->actingAs($admin)->delete(route('admin.polis.destroy', $poli))
            ->assertRedirect(route('admin.polis.index'));
        $this->assertDatabaseMissing('polis', ['id' => $poli->id]);

        // Deleting a poli that still has doctors is blocked
        $usedPoli = Poli::has('doctors')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.polis.destroy', $usedPoli))
            ->assertRedirect(route('admin.polis.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('polis', ['id' => $usedPoli->id]);
    }

    public function test_admin_can_crud_schedules_with_validation_and_booking_guard(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $doctor = Doctor::firstOrFail();

        $this->actingAs($admin)->get(route('admin.schedules.index'))
            ->assertOk()
            ->assertSee('Jadwal Praktik Dokter');

        // Reject jam_selesai <= jam_mulai
        $this->actingAs($admin)->post(route('admin.schedules.store'), [
            'doctor_id' => $doctor->id,
            'hari' => 'Minggu',
            'jam_mulai' => '15:00',
            'jam_selesai' => '10:00',
            'kuota' => 15,
        ])->assertSessionHasErrors(['jam_selesai']);

        // Store valid schedule
        $this->actingAs($admin)->post(route('admin.schedules.store'), [
            'doctor_id' => $doctor->id,
            'hari' => 'Minggu',
            'jam_mulai' => '09:00',
            'jam_selesai' => '13:00',
            'kuota' => 12,
        ])->assertRedirect(route('admin.schedules.index'));

        $schedule = Schedule::where('doctor_id', $doctor->id)->where('hari', 'Minggu')->firstOrFail();

        // Duplicate doctor + hari rejected
        $this->actingAs($admin)->post(route('admin.schedules.store'), [
            'doctor_id' => $doctor->id,
            'hari' => 'Minggu',
            'jam_mulai' => '14:00',
            'jam_selesai' => '17:00',
            'kuota' => 8,
        ])->assertSessionHasErrors(['hari']);

        // Update schedule
        $this->actingAs($admin)->put(route('admin.schedules.update', $schedule), [
            'doctor_id' => $doctor->id,
            'hari' => 'Minggu',
            'jam_mulai' => '10:00',
            'jam_selesai' => '14:00',
            'kuota' => 18,
        ])->assertRedirect(route('admin.schedules.index'));
        $this->assertDatabaseHas('schedules', ['id' => $schedule->id, 'kuota' => 18, 'jam_mulai' => '10:00']);

        // Attach active future booking -> delete blocked
        $patient = Patient::first() ?? Patient::create([
            'mrn' => '#GM-8881',
            'full_name' => 'Pasien Jadwal Uji',
            'phone' => '0812-0000-8881',
        ]);
        $booking = Booking::create([
            'booking_code' => 'BK-SCH-GUARD',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'schedule_id' => $schedule->id,
            'booking_date' => Carbon::today()->addDays(5)->toDateString(),
            'booking_time' => '10:00',
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '11:00:00',
            'status' => 'confirmed',
            'total_amount' => 150000,
            'payment_status' => 'unpaid',
        ]);

        $this->actingAs($admin)->delete(route('admin.schedules.destroy', $schedule))
            ->assertRedirect(route('admin.schedules.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('schedules', ['id' => $schedule->id]);

        // Cancel booking -> delete allowed
        $booking->update(['status' => 'cancelled']);
        $this->actingAs($admin)->delete(route('admin.schedules.destroy', $schedule))
            ->assertRedirect(route('admin.schedules.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);
    }

    public function test_admin_can_crud_patients_search_view_history_and_guard_delete(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.patients.store'), [
            'full_name' => 'Dewi Lestari',
            'nik' => '3201012345678901',
            'phone' => '0812-3456-7890',
            'dob' => '1994-05-12',
            'gender' => 'Perempuan',
            'blood_type' => 'O+',
            'address' => 'Jl. Melati No. 10, Jakarta',
            'allergies_text' => 'Penisilin, Debu',
            'past_illnesses_text' => 'Asma',
            'regular_meds_text' => 'Salbutamol',
        ])->assertRedirect(route('admin.patients.index'));

        $patient = Patient::where('full_name', 'Dewi Lestari')->firstOrFail();
        $this->assertStringStartsWith('#GM-', $patient->mrn);
        $this->assertSame(['Penisilin', 'Debu'], $patient->allergies);

        $this->actingAs($admin)->get(route('admin.patients.index', ['q' => 'Dewi']))
            ->assertOk()
            ->assertSee('Dewi Lestari')
            ->assertSee($patient->mrn);

        $this->actingAs($admin)->get(route('admin.patients.show', $patient))
            ->assertOk()
            ->assertSee('Dewi Lestari')
            ->assertSee('Penisilin, Debu');

        $this->actingAs($admin)->put(route('admin.patients.update', $patient), [
            'full_name' => 'Dewi Lestari Putri',
            'phone' => '0812-9999-1111',
            'gender' => 'Perempuan',
            'blood_type' => 'O+',
        ])->assertRedirect(route('admin.patients.index'));
        $this->assertDatabaseHas('patients', ['id' => $patient->id, 'full_name' => 'Dewi Lestari Putri']);

        $doctor = Doctor::firstOrFail();
        $booking = Booking::create([
            'booking_code' => 'BK-PAT-GUARD',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'booking_date' => Carbon::today()->toDateString(),
            'booking_time' => 'Antrean Klinik',
            'status' => 'confirmed',
            'total_amount' => 150000,
            'payment_status' => 'unpaid',
        ]);

        // Blocked while booking exists
        $this->actingAs($admin)->delete(route('admin.patients.destroy', $patient))
            ->assertRedirect(route('admin.patients.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('patients', ['id' => $patient->id]);

        // Delete succeeds once no booking/payment references it
        $booking->delete();
        $this->actingAs($admin)->delete(route('admin.patients.destroy', $patient))
            ->assertRedirect(route('admin.patients.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
    }
}
