<?php

use App\Http\Controllers\Admin\TiketController as AdminTiketController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAreaWisataController;
use App\Http\Controllers\TentangKamiController;
use App\Http\Controllers\TiketController;
use App\Models\Tiket;
use Illuminate\Support\Facades\Route;

// Halaman Beranda
Route::get('/', function () {
    $tikets = Tiket::query()
        ->where('is_active', true)
        ->orderBy('tiket_id')
        ->get();

    return view('beranda', [
        'tikets' => $tikets,
    ]);
})->name('home');

// Halaman Informasi Publik
Route::get('/area-wisata', [PublicAreaWisataController::class, 'index'])
    ->name('area-wisata.index');

Route::get('/tentang-kami', [TentangKamiController::class, 'index'])
    ->name('tentang-kami.index');

Route::get('/faq', [FaqController::class, 'index'])
    ->name('faq.index');

Route::get('/tiket', [TiketController::class, 'index'])
    ->name('tiket.index');

// Register dan Login Pengunjung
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

// Halaman Khusus Pengunjung yang Sudah Login
Route::middleware('auth')->group(function () {
    // 1. Menampilkan halaman detail tiket
    Route::get('/pesanan/tiket/{tiket}', [PemesananController::class, 'create'])
        ->name('pesanan.create');

    // 2. Menyimpan pilihan tiket sementara
    Route::post('/pesanan/data', [PemesananController::class, 'simpanPilihan'])
        ->name('pesanan.data.store');

    // 3. Menampilkan halaman data pesanan
    Route::get('/pesanan/data', [PemesananController::class, 'data'])
        ->name('pesanan.data');

    // 4. Menyimpan pesanan ke database
    Route::post('/pesanan', [PemesananController::class, 'store'])
        ->name('pesanan.store');

    // 5. Menampilkan Halaman Checkout
    Route::get('/pesanan/{pesanan}/checkout', [PemesananController::class, 'checkout'])
        ->name('pesanan.checkout');

    // Profil Pengunjung
    Route::get('/profil', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Logout Pengunjung
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Sementara untuk testing lokal CRUD Jenis Tiket (hindari bentrok dengan AdminAuthController yang belum ada)
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('tiket', AdminTiketController::class)->except(['show']);
    });

/*
// Aktifkan kembali blok ini jika AdminAuthController sudah tersedia:
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::middleware('guest:admin')->group(function () {
            Route::get('/login', [AdminAuthController::class, 'showLogin'])
                ->name('login');

            Route::post('/login', [AdminAuthController::class, 'login'])
                ->name('login.store');
        });

        Route::middleware('auth:admin')->group(function () {
            Route::post('/logout', [AdminAuthController::class, 'logout'])
                ->name('logout');
        });
    });
*/