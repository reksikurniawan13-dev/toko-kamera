<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CameraController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// halaman pertama = login (nama 'login' dipakai middleware auth)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// semua halaman data hanya untuk admin yang sudah login
Route::middleware('auth')->group(function () {
    // form tambah/edit memakai modal, jadi create/show/edit tidak dipakai
    Route::resource('cameras', CameraController::class)->except(['create', 'show', 'edit']);
    Route::resource('transactions', TransactionController::class)->except(['create', 'show', 'edit']);
    Route::get('transactions/{transaction}/print', [TransactionController::class, 'print'])->name('transactions.print');
});
