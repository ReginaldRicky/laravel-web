<?php

use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/pcr', function () {
    return 'Selamat Datang di Website Kampus PCR!';
});

Route::get('/mahasiswa', function () {
    return 'Hallo Mahasiswa';
});

Route::get('/nama/{param1}', function ($param1) {
    return 'Nama saya: '.$param1;
});

Route::get('/nim/{param1?}', function ($param1 = '') {
    return 'Nim saya: '.$param1;
});

Route::get('/mahasiswa/{param1}', [MahasiswaController::class, 'show']);

Route::get('/about', function () {
    return view('halaman-about');
});

// Route::get('/matakuliah', [MatakuliahController::class, 'index'])->name('matakuliah');


Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::post('/question/store', [QuestionController::class, 'store'])
		->name('question.store');

// Route::get('/auth', [AuthController::class, 'index']);

// Route::get('/auth/login', [AuthController::class, 'login']);


Route::get('/pegawai', [PegawaiController::class, 'index']);

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Route::get('/pegawai', [PegawaiController::class, 'index']);

Route::resource('pelanggan', PelangganController::class);

Route::resource('/user', UserController::class);
//test
