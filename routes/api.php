<?php

use App\Http\Controllers\Api\ClinicApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('/health', [ClinicApiController::class, 'health'])->name('health');
    Route::get('/polis', [ClinicApiController::class, 'polis'])->name('polis');
    Route::get('/doctors', [ClinicApiController::class, 'doctors'])->name('doctors');
    Route::get('/queues/today', [ClinicApiController::class, 'todayQueues'])->name('queues.today');
    Route::post('/bookings', [ClinicApiController::class, 'storeBooking'])->name('bookings.store');
    Route::get('/bookings/{bookingCode}', [ClinicApiController::class, 'showBooking'])->name('bookings.show');
    Route::get('/icd10/search', [ClinicApiController::class, 'searchIcd10'])->name('icd10.search');

    Route::prefix('wilayah')->name('wilayah.')->group(function () {
        Route::get('/provinces', [ClinicApiController::class, 'provinces'])->name('provinces');
        Route::get('/regencies/{provinceId}', [ClinicApiController::class, 'regencies'])->name('regencies');
        Route::get('/districts/{regencyId}', [ClinicApiController::class, 'districts'])->name('districts');
        Route::get('/villages/{districtId}', [ClinicApiController::class, 'villages'])->name('villages');
    });
});
