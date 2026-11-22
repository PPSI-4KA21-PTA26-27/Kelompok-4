<?php
use App\Http\Controllers\{AdminAuthController, AdminLaptopController, AdminPemesananController, AdminUlasanController, PemesananController, PublikController, UlasanController};
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublikController::class, 'beranda'])->name('beranda');
Route::get('/katalog', [PublikController::class, 'katalog'])->name('katalog');
Route::get('/katalog/{kode}', [PublikController::class, 'detail'])->name('detail');
Route::get('/informasi-sewa', [PublikController::class, 'informasi'])->name('informasi');
Route::get('/tentang-kami', [PublikController::class, 'tentang'])->name('tentang');

// Pemesanan (publik)
Route::get('/pesan/{kode}', [PemesananController::class, 'create'])->name('pemesanan.create');
Route::post('/pesan/{kode}', [PemesananController::class, 'store'])->middleware('throttle:6,1')->name('pemesanan.store');
Route::get('/pesanan/{token}', [PemesananController::class, 'konfirmasi'])->name('pemesanan.konfirmasi');

// Ulasan pelanggan: hanya tulis & lihat (ubah/hapus hanya oleh admin)
Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan.index');
Route::get('/ulasan/tulis', [UlasanController::class, 'create'])->name('ulasan.create');
Route::post('/ulasan', [UlasanController::class, 'store'])->middleware('throttle:3,60')->name('ulasan.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'form'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
    Route::middleware(AdminOnly::class)->group(function () {
        Route::redirect('/', '/admin/pemesanan');
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('pemesanan', [AdminPemesananController::class, 'index'])->name('pemesanan');
        Route::get('pemesanan-export', [AdminPemesananController::class, 'export'])->name('pemesanan.export');
        Route::get('pemesanan/{pemesanan}', [AdminPemesananController::class, 'show'])->whereNumber('pemesanan')->name('pemesanan.show');
        Route::post('pemesanan/{pemesanan}/status', [AdminPemesananController::class, 'status'])->name('pemesanan.status');
        Route::post('pemesanan/{pemesanan}/masa-sewa', [AdminPemesananController::class, 'masaSewa'])->name('pemesanan.masa');
        Route::post('pemesanan/{pemesanan}/batalkan', [AdminPemesananController::class, 'batalkan'])->name('pemesanan.batal');
        Route::post('pemesanan/{pemesanan}/catatan', [AdminPemesananController::class, 'catatan'])->name('pemesanan.catatan');
        Route::post('pemesanan/{pemesanan}/arsip', [AdminPemesananController::class, 'arsip'])->name('pemesanan.arsip');
        Route::post('pemesanan/{pemesanan}/pulihkan', [AdminPemesananController::class, 'pulihkan'])->name('pemesanan.pulihkan');
        Route::get('ulasan', [AdminUlasanController::class, 'index'])->name('ulasan');
        Route::delete('ulasan/{ulasan}', [AdminUlasanController::class, 'destroy'])->name('ulasan.destroy');
        Route::post('ulasan-hapus', [AdminUlasanController::class, 'hapusMassal'])->name('ulasan.massal');
        Route::delete('laptop/{laptop}', [AdminLaptopController::class, 'destroy'])->name('laptop.destroy');
        Route::get('laptop', [AdminLaptopController::class, 'index'])->name('laptop');
        Route::post('laptop', [AdminLaptopController::class, 'store'])->name('laptop.store');
        Route::put('laptop/{laptop}', [AdminLaptopController::class, 'update'])->name('laptop.update');
        Route::post('laptop/{laptop}/toggle', [AdminLaptopController::class, 'toggle'])->name('laptop.toggle');
    });
});
