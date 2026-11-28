<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;

Route::get('/', function () {
    return view('home');
});

//Jalur autentikasi (Login, Register, Password Reset)
Auth::routes();

// Route untuk Dashboard setelah login
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Jalur Resource CRUD Data Siswa (Dilindungi Middleware Auth)
Route::middleware(['auth'])->group(function (){
        Route::get('/siswa/export/excel', [SiswaController::class, 'exportExcel'])->name('siswa.export.excel');
        Route::get('/siswa/export/pdf', [SiswaController::class, 'exportPdf'])->name('siswa.export.pdf');
        Route::resource('siswa', SiswaController::class);
    });
