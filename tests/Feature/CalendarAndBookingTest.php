<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarAndBookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed');
        $user = User::where('role', 'user')->first() ?? User::factory()->create(['role' => 'user']);
        $this->actingAs($user);
    }

    /**
     * 1. Test sistem antrean per hari: beberapa pasien boleh booking pada dokter, tanggal, dan jam yang sama.
     */
    public function test_booking_on_same_doctor_date_and_time_succeeds_with_daily_queue(): void
    {
        $doctor = Doctor::first();
        $targetDate = Carbon::today()->addDays(3)->toDateString();

        // Booking 1: 09:00 - 10:00
        $response1 = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'patient_name' => 'Pasien Pertama',
            'phone' => '081234567801',
            'symptoms' => 'Pemeriksaan rutin pertama',
        ]);

        $response1->assertOk()
            ->assertJsonPath('success', true);

        // Booking 2: Dokter yang sama, tanggal yang sama, jam yang sama -> harus BERHASIL dengan nomor antrean berikutnya
        $response2 = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'patient_name' => 'Pasien Kedua',
            'phone' => '081234567802',
            'symptoms' => 'Pemeriksaan kedua di jam sama',
        ]);

        $response2->assertOk()
            ->assertJsonPath('success', true);

        $this->assertNotEquals(
            $response1->json('queue.queue_number'),
            $response2->json('queue.queue_number')
        );
    }

    /**
     * 2. Test booking per jam untuk H+1 dan H+2 harus ditolak (minimal H-3 sebelum kedatangan),
     *    dan booking hari ini masuk ke mode Antrean Klinik (tanpa pilih jam).
     */
    public function test_hourly_booking_requires_minimum_three_days_advance_and_today_uses_queue(): void
    {
        $doctor = Doctor::first();

        // H+1 & H+2 ditolak untuk booking per jam
        foreach ([1, 2] as $daysAhead) {
            $response = $this->postJson(route('booking.store'), [
                'doctor_id' => $doctor->id,
                'booking_date' => Carbon::today()->addDays($daysAhead)->toDateString(),
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '10:00:00',
                'patient_name' => "Pasien H+{$daysAhead}",
                'phone' => '081234567804',
                'symptoms' => 'Konsultasi per jam terlalu dekat',
            ]);

            $response->assertStatus(422)
                ->assertJsonValidationErrors(['booking_date']);

            $this->assertStringContainsString('H-3', $response->json('errors.booking_date.0'));
        }

        // Hari ini (H-0) diterima sebagai Antrean Klinik (tanpa pilih jam)
        $todayRes = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => Carbon::today()->toDateString(),
            'patient_name' => 'Pasien Antrean Hari Ini',
            'phone' => '081234567805',
            'symptoms' => 'Keluhan mendadak hari ini',
        ]);

        $todayRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('booking.booking_time', 'Antrean Klinik');
    }

    /**
     * 3. Test jadwal yang bersebelahan (adjacent) tetap boleh digunakan.
     * Misalnya booking pertama selesai pukul 09.00 dan booking berikutnya dimulai pukul 09.00.
     */
    public function test_adjacent_time_slots_are_allowed(): void
    {
        $doctor = Doctor::first();
        $targetDate = Carbon::today()->addDays(3)->toDateString();

        // Booking 1: 08:00 - 09:00
        $response1 = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '09:00:00',
            'patient_name' => 'Pasien Sesi Pagi 1',
            'phone' => '081234567806',
            'symptoms' => 'Kontrol gula darah',
        ]);
        $response1->assertOk();

        // Booking 2: 09:00 - 10:00 (Tepat bersebelahan di 09:00)
        $response2 = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'patient_name' => 'Pasien Sesi Pagi 2',
            'phone' => '081234567807',
            'symptoms' => 'Kontrol tensi',
        ]);
        $response2->assertOk();

        // Booking 3: 10:00 - 11:00 (Tepat bersebelahan di 10:00)
        $response3 = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '11:00:00',
            'patient_name' => 'Pasien Sesi Pagi 3',
            'phone' => '081234567808',
            'symptoms' => 'Konsultasi vitamin',
        ]);
        $response3->assertOk();
    }

    /**
     * 4. Test booking pada dokter yang berbeda di jam dan tanggal yang sama harus berhasil.
     */
    public function test_booking_on_different_doctors_at_same_time_succeeds(): void
    {
        $doctors = Doctor::take(2)->get();
        $this->assertCount(2, $doctors);

        $docA = $doctors[0];
        $docB = $doctors[1];
        $targetDate = Carbon::today()->addDays(3)->toDateString();

        // Booking untuk Dokter A di 09:00 - 10:00
        $resA = $this->postJson(route('booking.store'), [
            'doctor_id' => $docA->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'patient_name' => 'Pasien Dokter A',
            'phone' => '081234567809',
            'symptoms' => 'Keluhan A',
        ]);
        $resA->assertOk();

        // Booking untuk Dokter B di 09:00 - 10:00 (Jam & Tanggal sama, Dokter beda)
        $resB = $this->postJson(route('booking.store'), [
            'doctor_id' => $docB->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'patient_name' => 'Pasien Dokter B',
            'phone' => '081234567810',
            'symptoms' => 'Keluhan B',
        ]);
        $resB->assertOk();
    }

    /**
     * 5. Test booking pada tanggal yang berbeda di jam yang sama harus berhasil.
     */
    public function test_booking_on_different_dates_at_same_time_succeeds(): void
    {
        $doctor = Doctor::first();
        $date1 = Carbon::today()->addDays(3)->toDateString();
        $date2 = Carbon::today()->addDays(4)->toDateString();

        // Tanggal 1
        $res1 = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $date1,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '11:00:00',
            'patient_name' => 'Pasien Hari Jumat',
            'phone' => '081234567811',
            'symptoms' => 'Keluhan Jumat',
        ]);
        $res1->assertOk();

        // Tanggal 2
        $res2 = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $date2,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '11:00:00',
            'patient_name' => 'Pasien Hari Sabtu',
            'phone' => '081234567812',
            'symptoms' => 'Keluhan Sabtu',
        ]);
        $res2->assertOk();
    }

    /**
     * 6. Test booking setelah jadwal sebelumnya dibatalkan harus berhasil (slot kembali tersedia).
     */
    public function test_booking_after_previous_schedule_is_cancelled_succeeds(): void
    {
        $doctor = Doctor::first();
        $targetDate = Carbon::today()->addDays(3)->toDateString();

        // Buat booking awal
        $res1 = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '11:00:00',
            'jam_selesai' => '12:00:00',
            'patient_name' => 'Pasien Batal',
            'phone' => '081234567813',
            'symptoms' => 'Keluhan awal',
        ]);
        $res1->assertOk();

        $bookingId = $res1->json('booking.id');
        $booking = Booking::find($bookingId);

        // Batalkan booking via endpoint pembatalan
        $admin = User::where('role', 'admin')->first();
        $cancelRes = $this->actingAs($admin)->postJson(route('booking.cancel', $booking->id));
        $cancelRes->assertOk();

        $this->assertEquals('cancelled', $booking->fresh()->status);

        // Buat booking baru pada slot yang sama persis: harus BERHASIL
        $res2 = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '11:00:00',
            'jam_selesai' => '12:00:00',
            'patient_name' => 'Pasien Baru Pengganti',
            'phone' => '081234567814',
            'symptoms' => 'Keluhan pengganti',
        ]);
        $res2->assertOk()
            ->assertJsonPath('success', true);
    }

    /**
     * 7. Test dokter tidak memiliki batasan kuota harian untuk mengobati pasien.
     */
    public function test_doctor_has_no_daily_quota_limit_and_accepts_multiple_bookings(): void
    {
        $doctor = Doctor::first();
        $targetDate = Carbon::today()->addDays(3)->toDateString();

        // Meskipun kuota di jadwal bernilai kecil, sistem tetap menerima pasien tanpa batas kuota
        Schedule::where('doctor_id', $doctor->id)->update(['kuota' => 2]);

        for ($i = 1; $i <= 3; $i++) {
            $res = $this->postJson(route('booking.store'), [
                'doctor_id' => $doctor->id,
                'booking_date' => $targetDate,
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '10:00:00',
                'patient_name' => "Pasien Antrean {$i}",
                'phone' => '08123456781'.$i,
                'symptoms' => "Pemeriksaan {$i}",
            ]);
            $res->assertOk()->assertJsonPath('success', true);
        }
    }

    /**
     * 8. Test calendar data API endpoint returns real database data and daily queue summary.
     */
    public function test_calendar_data_api_returns_database_records(): void
    {
        $doctor = Doctor::first();
        $targetDate = Carbon::today()->addDays(3)->toDateString();

        // Create two bookings at 08:00 on the same date for the same doctor
        $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '09:00:00',
            'patient_name' => 'Antrean Jam 8 Pertama',
            'phone' => '081234560001',
            'symptoms' => 'Keluhan pertama jam 8',
        ])->assertOk();

        $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $targetDate,
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '09:00:00',
            'patient_name' => 'Antrean Jam 8 Kedua',
            'phone' => '081234560002',
            'symptoms' => 'Keluhan kedua jam 8',
        ])->assertOk();

        $response = $this->getJson(route('calendar.data', [
            'doctor_id' => $doctor->id,
            'date' => $targetDate,
        ]));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'date',
                'doctors',
                'bookings',
                'daily_queues',
            ]);

        $dailyQueue = $response->json('daily_queues.'.$doctor->id);
        $this->assertNotNull($dailyQueue);
        $this->assertGreaterThanOrEqual(2, $dailyQueue['active_count']);
        $this->assertGreaterThanOrEqual(2, $dailyQueue['by_hour']['08:00'] ?? 0);
    }

    /**
     * 9. Test calendar view loads and renders with real doctor tabs and view switcher.
     */
    public function test_calendar_view_loads_successfully(): void
    {
        $response = $this->get(route('calendar'));

        $response->assertOk();
        $response->assertSee('Kalender');
        $response->assertSee('Jadwal Praktik Dokter');
        $response->assertSee('Dr. Lina Wijaya');
        $response->assertSee('Harian');
        $response->assertSee('Mingguan');
        $response->assertSee('Bulanan');
    }

    /**
     * 10. Test booking pada tanggal masa lalu harus ditolak (past date blocking).
     */
    public function test_booking_on_past_date_is_rejected(): void
    {
        $doctor = Doctor::first();
        $pastDate = Carbon::yesterday()->toDateString();

        $response = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $pastDate,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'patient_name' => 'Pasien Kemarin',
            'phone' => '081234567899',
            'symptoms' => 'Batuk dan pilek',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['booking_date']);

        $this->assertStringContainsString('terlewati', $response->json('errors.booking_date.0'));
    }

    /**
     * 11. Test booking pada tanggal hari ini atau mendatang berhasil diterima.
     */
    public function test_booking_on_today_or_future_date_is_accepted(): void
    {
        $doctor = Doctor::first();
        $futureDate = Carbon::today()->addDays(3)->toDateString();

        $response = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $futureDate,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '11:00:00',
            'patient_name' => 'Pasien Masa Depan',
            'phone' => '081234567888',
            'symptoms' => 'Konsultasi kesehatan umum',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('bookings', [
            'doctor_id' => $doctor->id,
            'jam_mulai' => '10:00:00',
        ]);

        $bookingId = $response->json('booking.id');
        $created = Booking::find($bookingId);
        $this->assertNotNull($created);
        $this->assertEquals($futureDate, Carbon::parse($created->booking_date)->toDateString());
    }

    /**
     * 12. Test booking pada jam sore dan malam (misal 05 PM / 17:00 dan 07 PM / 19:00) berhasil diterima.
     */
    public function test_booking_afternoon_and_evening_hours_is_accepted(): void
    {
        $doctor = Doctor::first();
        $targetDate = Carbon::today()->addDays(3)->toDateString();

        // Booking jam 17:00 (05 PM)
        $response = $this->postJson(route('booking.store'), [
            'doctor_id' => $doctor->id,
            'booking_date' => $targetDate,
            'booking_time' => '05 PM',
            'jam_mulai' => '17:00:00',
            'jam_selesai' => '18:00:00',
            'patient_name' => 'Pasien Sore Hari',
            'phone' => '081234567777',
            'symptoms' => 'Pemeriksaan lanjutan sore hari',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $bookingId = $response->json('booking.id');
        $created = Booking::find($bookingId);
        $this->assertNotNull($created);
        $this->assertEquals('17:00:00', $created->jam_mulai);
        $this->assertEquals('18:00:00', $created->jam_selesai);
    }

    /**
     * 13. Test sistem otomatis menyesuaikan dokter berdasarkan keluhan tanpa perlu memilih dokter manual.
     */
    public function test_booking_automatically_matches_doctor_from_symptoms(): void
    {
        $targetDate = Carbon::today()->addDays(3)->toDateString();

        $resCardio = $this->postJson(route('booking.store'), [
            'booking_date' => $targetDate,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'patient_name' => 'Pasien Keluhan Dada',
            'phone' => '081234560011',
            'symptoms' => 'Nyeri dada sebelah kiri dan sesak napas',
            'auto_match_doctor' => true,
        ]);

        $resCardio->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('booking.doctor.nama_dokter', 'Dr. Lina Wijaya');

        $resNeuro = $this->postJson(route('booking.store'), [
            'booking_date' => $targetDate,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'patient_name' => 'Pasien Keluhan Kepala',
            'phone' => '081234560012',
            'symptoms' => 'Migrain berdenyut dan vertigo',
            'auto_match_doctor' => true,
        ]);

        $resNeuro->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('booking.doctor.nama_dokter', 'Dr. Anaya Kapoor');
    }
}
