<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\MobilController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware(['auth', 'role:admin']);



Route::get('register', [RegisterController::class, 'index'])->name('register');
Route::post('register', [RegisterController::class, 'store'])->name('register.store');
Route::get('login', [LoginController::class, 'index'])->name('login');
Route::post('login', [LoginController::class, 'proses'])->name('login.proses');
Route::get('login/keluar', [LoginController::class, 'keluar'])->name('login.keluar');

Route::get('users', function () {
    return view('users.index');
})->name('users')->middleware('auth');

Route::get('mobil', function () {
    return view('mobil.index');
})->name('mobil')->middleware('auth');

// detail view for single mobil (public)
Route::get('mobil/{id}', [MobilController::class, 'show'])->name('mobil.show');


Route::get('transaksi', [TransaksiController::class, 'index'])
    ->name('transaksi')
    ->middleware('auth');

Route::get('laporan', function () {
    return view('laporan.index');
})->name('laporan')->middleware('auth');

Route::get('sewa', function () {
    return view('sewa.index');
})->name('sewa')->middleware('auth');

Route::get('/', [HomeController::class, 'index'])->name('home');
