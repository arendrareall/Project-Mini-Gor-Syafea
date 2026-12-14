<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\OwnerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Sewa Lapangan Mini GOR Syafea
|--------------------------------------------------------------------------
*/

// Rute Pengunjung & Pelanggan (Home, Jadwal, Form Pemesanan, Riwayat)
Route::get('/', [BookingController::class, 'index'])->name('booking.index');
Route::get('/jadwal-data', [BookingController::class, 'scheduleData'])->name('booking.schedule');
Route::get('/riwayat', [BookingController::class, 'history'])->name('booking.history');
Route::get('/pemesanan', [BookingController::class, 'create'])->name('booking.create');
Route::post('/pemesanan', [BookingController::class, 'store'])->name('booking.store');

// Rute Autentikasi Terpadu (Member, Admin, Pemilik)
Route::post('/login/member', [AuthController::class, 'loginMember'])->name('auth.member.login');
Route::post('/register/member', [AuthController::class, 'registerMember'])->name('auth.member.register');
Route::post('/logout/member', [AuthController::class, 'logoutMember'])->name('auth.member.logout');

Route::post('/admin/login', [AuthController::class, 'loginAdmin'])->name('auth.admin.login');
Route::post('/admin/logout', [AuthController::class, 'logoutAdmin'])->name('auth.admin.logout');

Route::post('/owner/login', [AuthController::class, 'loginOwner'])->name('auth.owner.login');
Route::post('/owner/logout', [AuthController::class, 'logoutOwner'])->name('auth.owner.logout');

// Rute Admin Panel (Verifikasi Pembayaran, Lihat Bukti, Cetak Nota Resmi)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::post('/verify/{booking}', [AdminController::class, 'verify'])->name('verify');
    Route::get('/bukti/{booking}', [AdminController::class, 'proof'])->name('proof');
    Route::get('/nota/{booking}', [AdminController::class, 'receipt'])->name('receipt');
});

// Rute Portal Pemilik (Laporan Rekap Keuangan & Grafik Omzet)
Route::prefix('owner')->name('owner.')->group(function () {
    Route::get('/', [OwnerController::class, 'index'])->name('index');
    Route::get('/report', [OwnerController::class, 'report'])->name('report');
});
