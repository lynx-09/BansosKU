<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenerimaBansosController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


//protected route, hanya bisa diakses jika sudah login
Route::middleware(['auth'])->group(function () {
    Route::get('/penerimabansoss/download-pdf', [PenerimaBansosController::class, 'downloadPdf'])->name('penerimabansoss.pdf');
    Route::resource('penerimabansoss', PenerimaBansosController::class);
});