<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\PasswordController;


Route::get('/', function () {
    return view('welcome');
});

// Route::get('/beranda', [HalamanController::class, 'index'])->name('beranda');
// Route::get('/materi/{id}', [HalamanController::class, 'detail'])->name('materi.detail');
// Route::get('/tentang', [HalamanController::class, 'tentang'])->name('tentang');
// Route::get('/kontak', [HalamanController::class, 'kontak'])->name('kontak');
// Route::post('/kontak', [HalamanController::class, 'kirimKontak'])->name('kontak.kirim');
// Route::get('/kontak/{pesan}/edit', [HalamanController::class, 'editPesan'])->name('pesan.edit');
// Route::put('/kontak/{pesan}', [HalamanController::class, 'updatePesan'])->name('pesan.update');
// Route::delete('/kontak/{pesan}', [HalamanController::class, 'hapusPesan'])->name('pesan.hapus');

Route::get('/beranda', [HalamanController::class, 'beranda'])->name('beranda');
Route::get('/materi/{id}', [HalamanController::class, 'detail'])->name('materi.detail');
Route::get('/tentang', [HalamanController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HalamanController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [HalamanController::class, 'kirimKontak'])->name('kontak.kirim');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/kontak/{pesan}/edit', [HalamanController::class, 'editPesan'])->name('pesan.edit');
    Route::put('/kontak/{pesan}', [HalamanController::class, 'updatePesan'])->name('pesan.update');
    Route::delete('/kontak/{pesan}', [HalamanController::class, 'hapusPesan'])->name('pesan.hapus');
    Route::get('/ganti-password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/ganti-password', [PasswordController::class, 'update'])->name('password.update');
});

Route::middleware('guest')->group(function () {
    Route::get('/lupa-password', [ForgotPasswordController::class, 'formLupa'])->name('password.request');
    Route::post('/lupa-password', [ForgotPasswordController::class, 'kirimOtp'])->name('password.otp.send');
    Route::get('/reset-password', [ForgotPasswordController::class, 'formReset'])->name('password.reset.form');
    Route::post('/reset-password', [ForgotPasswordController::class, 'prosesReset'])->name('password.reset.update');
});
