
<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminDoctorController;
use App\Http\Controllers\AdminPatientController;
use App\Http\Controllers\AdminPoliController;
use App\Http\Controllers\AdminScheduleController;
use App\Http\Controllers\ApotekerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =====================================================
// AUTHENTICATION ROUTES
// =====================================================

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::get('/login/dokter', [AuthController::class, 'showDoctorLoginForm'])
    ->name('login.doctor');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/quick-login/{role}', [AuthController::class, 'quickLogin'])
    ->name('quick-login');

// =====================================================
// PUBLIC CLINIC LANDING & PATIENT PORTAL ROUTES
// =====================================================

Route::get('/', [HomeController::class, 'landing'])
    ->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/pasient', [HomeController::class, 'index'])
        ->name('patient.dashboard');

    Route::get('/appointment-status', [HomeController::class, 'getAppointmentStatus'])
        ->name('appointment.status');

    Route::post('/booking', [HomeController::class, 'storeBooking'])
        ->name('booking.store');

    Route::post('/booking/{booking}/cancel', [HomeController::class, 'cancelBooking'])
        ->name('booking.cancel');

    Route::post('/booking/{booking}/reschedule', [HomeController::class, 'rescheduleBooking'])
        ->name('booking.reschedule');

    Route::post('/payment', [HomeController::class, 'processPayment'])
        ->name('payment.process');

    Route::get('/calendar', [HomeController::class, 'calendar'])
        ->name('calendar');

    Route::get('/calendar/data', [HomeController::class, 'calendarData'])
        ->name('calendar.data');

    Route::get('/rekam-medis', [HomeController::class, 'medicalRecords'])
        ->name('rekam-medis');
});

// =====================================================
// USER PROFILE ROUTES (Protected by auth)
// =====================================================

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
});

// Storage fallback route for Windows environment
Route::get('/storage/{path}', [ProfileController::class, 'serveStorage'])
    ->where('path', '.*')
    ->name('storage.local');

// =====================================================
// DOCTOR ROUTES
// =====================================================

Route::middleware(['doctor'])
    ->prefix('doctor')
    ->name('doctor.')
    ->group(function () {

        Route::get('/', [DoctorController::class, 'index'])
            ->name('dashboard');

        Route::post('/queue/{queueId}/start', [DoctorController::class, 'startExam'])
            ->name('queue.start');

        Route::post('/queue/{queueId}/terima', [DoctorController::class, 'startExam'])
            ->name('terimaPeriksa');

        Route::post('/soap/{queueId}', [DoctorController::class, 'saveSoap'])
            ->name('saveSoap');

        Route::get('/obat/search', [DoctorController::class, 'searchObat'])
            ->name('obat.search');

        Route::get('/queue-summary', [DoctorController::class, 'queueSummary'])
            ->name('queueSummary');

        Route::post('/leaves', [DoctorController::class, 'storeLeave'])
            ->name('leaves.store');

        Route::delete('/leaves/{leave}', [DoctorController::class, 'destroyLeave'])
            ->name('leaves.destroy');
    });

// =====================================================
// ADMIN ROUTES
// Dilindungi oleh AdminMiddleware
// =====================================================

Route::middleware(['admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/calendar', [AdminController::class, 'calendar'])->name('calendar');
        Route::get('/export-csv', [AdminController::class, 'exportCsv'])->name('exportCsv');
        Route::post('/transaction', [AdminController::class, 'storeTransaction'])->name('storeTransaction');
        Route::post('/bookings/{booking}/pay', [AdminController::class, 'confirmCashierPayment'])->name('confirmPayment');

        // CRUD Dokter & Akun Login Dokter
        Route::get('/doctors', [AdminDoctorController::class, 'index'])->name('doctors.index');
        Route::post('/doctors', [AdminDoctorController::class, 'store'])->name('doctors.store');
        Route::get('/doctors/{doctor}', [AdminDoctorController::class, 'show'])->name('doctors.show');
        Route::put('/doctors/{doctor}', [AdminDoctorController::class, 'update'])->name('doctors.update');
        Route::delete('/doctors/{doctor}', [AdminDoctorController::class, 'destroy'])->name('doctors.destroy');

        // Master Data Poliklinik
        Route::get('/polis', [AdminPoliController::class, 'index'])->name('polis.index');
        Route::post('/polis', [AdminPoliController::class, 'store'])->name('polis.store');
        Route::put('/polis/{poli}', [AdminPoliController::class, 'update'])->name('polis.update');
        Route::delete('/polis/{poli}', [AdminPoliController::class, 'destroy'])->name('polis.destroy');

        // Master Data Jadwal Praktik Dokter
        Route::get('/schedules', [AdminScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/schedules', [AdminScheduleController::class, 'store'])->name('schedules.store');
        Route::put('/schedules/{schedule}', [AdminScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/schedules/{schedule}', [AdminScheduleController::class, 'destroy'])->name('schedules.destroy');

        // Master Data Pasien
        Route::get('/patients', [AdminPatientController::class, 'index'])->name('patients.index');
        Route::post('/patients', [AdminPatientController::class, 'store'])->name('patients.store');
        Route::get('/patients/{patient}', [AdminPatientController::class, 'show'])->name('patients.show');
        Route::put('/patients/{patient}', [AdminPatientController::class, 'update'])->name('patients.update');
        Route::delete('/patients/{patient}', [AdminPatientController::class, 'destroy'])->name('patients.destroy');
    });

// =====================================================
// APOTEKER ROUTES
// Fokus: MANAJEMEN OBAT DAN RESEP
// Dilindungi oleh ApotekerMiddleware
// =====================================================

Route::middleware(['apoteker'])
    ->prefix('apoteker')
    ->name('apoteker.')
    ->group(function () {
        Route::get('/', [ApotekerController::class, 'index'])->name('dashboard');
        Route::post('/tambah-obat', [ApotekerController::class, 'storeObat'])->name('tambahObat');
        Route::post('/update-stok', [ApotekerController::class, 'updateStok'])->name('updateStok');
        Route::post('/selesaikan-opname', [ApotekerController::class, 'selesaikanOpname'])->name('selesaikanOpname');
        Route::post('/resep/{bookingId}/acc', [ApotekerController::class, 'accResep'])->name('resep.acc');
        Route::post('/resep/{bookingId}/selesai', [ApotekerController::class, 'selesaiResep'])->name('resep.selesai');
        Route::get('/order-summary', [ApotekerController::class, 'orderSummary'])->name('orderSummary');
    });

// =====================================================
// OBAT MANAGEMENT ROUTES
// Harus dibatasi khusus untuk pengguna yang berwenang
// melalui middleware obat.manager
// =====================================================

Route::resource('obat', ObatController::class)
    ->middleware('obat.manager');
