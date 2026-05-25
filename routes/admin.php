<?php
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PrayerRequestController;






Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

   
    // Prayer Request routes
    Route::get('/admin/prayer-request', [PrayerRequestController::class, 'index'])->name('admin.prayer.request');
    Route::get('/admin/prayer-request/create', [PrayerRequestController::class, 'create'])->name('admin.prayer.request.create');
    Route::post('/admin/prayer-request/store', [PrayerRequestController::class, 'store'])->name('admin.prayer.request.store');
    Route::get('/admin/prayer-request/{id}', [PrayerRequestController::class, 'show'])->name('admin.prayer.request.show');
    Route::get('/admin/prayer-request/{id}/edit', [PrayerRequestController::class, 'edit'])->name('admin.prayer.request.edit');
    Route::put('/admin/prayer-request/{id}/update', [PrayerRequestController::class, 'update'])->name('admin.prayer.request.update');
    Route::delete('/admin/prayer-request/{id}/delete', [PrayerRequestController::class, 'destroy'])->name('admin.prayer.request.destroy');


});
