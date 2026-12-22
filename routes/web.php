<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AreaWisataController as AdminAreaWisataController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\TiketController as AdminTiketController;
use App\Http\Controllers\Admin\ValidasiTiketController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\ETiketController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAreaWisataController;
use App\Http\Controllers\TentangKamiController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\User\ETiketUserController;
use App\Models\Tiket;
use Illuminate\Support\Facades\Route;


// ======================================================
// HALAMAN BERANDA
// ======================================================

Route::get('/', function () {
    $tikets = Tiket::query()
        ->where('is_active', true)
        ->orderBy('tiket_id')
        ->get();

    return view('beranda', [
        'tikets' => $tikets,
    ]);
})->name('home');


// ======================================================
// HALAMAN INFORMASI PUBLIK
// ======================================================

Route::get('/area-wisata', [PublicAreaWisataController::class, 'index'])
    ->name('area-wisata.index');

Route::get('/tentang-kami', [TentangKamiController::class, 'index'])
    ->name('tentang-kami.index');

Route::get('/faq', [FaqController::class, 'index'])
    ->name('faq.index');

Route::get('/tiket', [TiketController::class, 'index'])
    ->name('tiket.index');

// 1. Menampilkan halaman detail tiket (bisa diakses sebelum login)
Route::get('/pesanan/tiket/{tiket}', [PemesananController::class, 'create'])
    ->name('pesanan.create');

// Halaman Daftar E-Tiket QR Pengunjung
Route::get('/e-tiket', [ETiketUserController::class, 'index'])
    ->name('user.etiket.index');

Route::get('/e-tiket/{kode_tiket}', [ETiketUserController::class, 'show'])
    ->name('user.etiket.show');


// ======================================================
// NOTIFIKASI PEMBAYARAN MIDTRANS
// ======================================================

Route::post(
    '/midtrans/notification',
    [MidtransNotificationController::class, 'handle']
)->name('midtrans.notification');


// ======================================================
// REGISTER, LOGIN, DAN RESET PASSWORD PENGUNJUNG
// ======================================================

Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/change-password', [ChangePasswordController::class, 'showChangePassword'])
        ->name('password.change');

    Route::post('/change-password', [ChangePasswordController::class, 'changePassword'])
        ->middleware('throttle:6,1')
        ->name('password.change.store');
});


// ======================================================
// HALAMAN KHUSUS PENGUNJUNG YANG SUDAH LOGIN
// ======================================================

Route::middleware('auth')->group(function () {

    // 2. Menyimpan pilihan tiket sementara
    Route::post('/pesanan/data', [PemesananController::class, 'simpanPilihan'])
        ->name('pesanan.data.store');

    // 3. Menampilkan halaman data pesanan
    Route::get('/pesanan/data', [PemesananController::class, 'data'])
        ->name('pesanan.data');

    // 4. Menyimpan pesanan ke database
    Route::post('/pesanan', [PemesananController::class, 'store'])
        ->name('pesanan.store');

    // 5. Menampilkan halaman checkout
    Route::get('/pesanan/{pesanan}/checkout', [PemesananController::class, 'checkout'])
        ->name('pesanan.checkout');

    // 6. Menampilkan halaman pembayaran berhasil
    Route::get('/pesanan/{pesanan}/berhasil', [PemesananController::class, 'berhasil'])
        ->name('pesanan.berhasil');

    // 7. Menampilkan E-Tiket setelah pembayaran berhasil
    Route::get('/pesanan/{pesanan}/e-tiket', [ETiketController::class, 'index'])
        ->name('pesanan.e-tiket');

    // 8. Mengunduh E-Tiket dalam bentuk PDF
    Route::get('/pesanan/{pesanan}/e-tiket/download', [ETiketController::class, 'download'])
        ->name('pesanan.e-tiket.download');

    // 9. Membuat transaksi pembayaran Midtrans
    Route::post('/pesanan/{pesanan}/pembayaran', [PemesananController::class, 'bayar'])
        ->name('pesanan.bayar');


    // ==================================================
    // PROFIL PENGUNJUNG
    // ==================================================

    // Halaman utama profil
        Route::get('/profil', [ProfileController::class, 'index'])
            ->name('profile.index');

        // Halaman edit profil
        Route::get('/profil/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        // Menyimpan perubahan profil
        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profile.update');

    // ==================================================
    // LOGOUT PENGUNJUNG
    // ==================================================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});


// ======================================================
// LOGIN, DASHBOARD, DAN VALIDASI TIKET ADMIN
// ======================================================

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

            // Logout Admin
            Route::post('/logout', [AdminAuthController::class, 'logout'])
                ->name('logout');

            // Dashboard Admin
            Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])
                ->name('dashboard');

            // Master data tiket
            Route::patch('tiket/{tiket}/toggle-status', [AdminTiketController::class, 'toggleStatus'])
                ->name('tiket.toggle-status');

            Route::resource('tiket', AdminTiketController::class)
                ->except(['show']);

            // Daftar pesanan
            Route::get('/pesanan', [AdminDashboardController::class, 'pesananIndex'])
                ->name('pesanan.index');

            // Master data area wisata
            Route::resource('area-wisata', AdminAreaWisataController::class)
                ->except(['show']);

            // Master data FAQ
            Route::resource('faq', AdminFaqController::class)
                ->except(['show']);

            // Detail pesanan
            Route::get('/pesanan/{pesanan_id}', [AdminDashboardController::class, 'pesananShow'])
                ->name('pesanan.show');

            // Validasi tiket
            Route::get('/tiket-validasi', [ValidasiTiketController::class, 'index'])
                ->name('validasi.index');

            Route::post('/tiket-validasi/generate-dummy', [ValidasiTiketController::class, 'generateDummy'])
                ->name('validasi.create');

            Route::post('/tiket-validasi/{eticket_id}/konfirmasi', [ValidasiTiketController::class, 'konfirmasiMasuk'])
                ->name('validasi.konfirmasi');

            // Laporan
            Route::get('/laporan', [AdminDashboardController::class, 'laporanIndex'])
                ->name('laporan.index');

            Route::get('/laporan/export', [AdminDashboardController::class, 'laporanExport'])
                ->name('laporan.export');
        });
    });