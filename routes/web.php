<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KegiatanController::class, 'publicIndex'])->name('home');
Route::get('/daftar-kegiatan', [KegiatanController::class, 'publicDaftar'])->name('public.daftar');
Route::get('/profil', [KegiatanController::class, 'publicProfil'])->name('public.profil');
Route::post('/kirim-pesan', [KegiatanController::class, 'kirimPesan'])->name('public.pesan');
Route::get('/kegiatan-detail/{id}', [KegiatanController::class, 'show'])->name('public.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/kegiatan/pdf', [KegiatanController::class, 'exportPdf'])->name('kegiatan.pdf');
    Route::delete('/dashboard/pesan/{id}', [KegiatanController::class, 'hapusPesan'])->name('pesan.destroy');
    Route::resource('/dashboard/kegiatan', KegiatanController::class);
    Route::resource('/dashboard/users', UserController::class)->except(['show']);
});