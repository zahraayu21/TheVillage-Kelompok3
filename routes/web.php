<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAreaWisataController;
use App\Http\Controllers\TentangKamiController;
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;
use App\Models\Tiket;

Route::get('/', function () {
    $tikets = Tiket::query()
        ->where('is_active', true)
        ->orderBy('tiket_id')
        ->get();

    return view('beranda', [
        'tikets' => $tikets,
    ]);
})->name('home');

Route::get('/area-wisata', [PublicAreaWisataController::class, 'index'])
    ->name('area-wisata.index');

Route::get('/tentang-kami', [TentangKamiController::class, 'index'])
    ->name('tentang-kami.index');

Route::get('/faq', [FaqController::class, 'index'])
    ->name('faq.index');

Route::get('/tiket', [TiketController::class, 'index'])
    ->name('tiket.index');

// Register dan login pengunjung
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Halaman khusus pengunjung yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/pesanan/tiket/{tiket}', [PemesananController::class, 'create'])
        ->name('pesanan.create');

    Route::get('/profil', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Login Admin memakai guard admin terpisah
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])
            ->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])
            ->name('login.store');
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->middleware('auth:admin')
        ->name('logout');
});


