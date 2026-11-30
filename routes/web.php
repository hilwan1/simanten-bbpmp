<?php

use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PermintaanAdminController;
use App\Http\Controllers\BarangAdminController;
use App\Http\Controllers\RiwayatAdminPermintaanController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\Auth\ForgotPasswordOtpController;
use App\Http\Controllers\PeminjamanKendaraanController;
use App\Http\Controllers\Admin\PegawaiAdminController;
use App\Http\Controllers\Admin\PeminjamanAdminController;
use App\Http\Controllers\Admin\RekapPeminjamanKendaraanController;
use App\Http\Controllers\Admin\RoleManagementController;
use App\Http\Controllers\Admin\KendaraanAdminController;
use App\Http\Controllers\Admin\AdminAccountController;

// ===== PUBLIC ROUTES (Tidak perlu login) =====
Route::get('/', [HomeController::class, 'index'])
    ->middleware('redirect.admin.home')
    ->name('home');
Route::get('/admin-register', [AdminController::class, 'showAdminRegister'])->name('admin.register.form');
Route::post('/admin-register', [AdminController::class, 'storeAdmin'])->name('admin.register.store');

Route::get('barang/daftar', [PermintaanController::class, 'daftarbarang'])->name('barang.daftar');

// ===== PERMINTAAN ROUTES (Public Access - Tidak perlu login) =====
Route::prefix('permintaan')->group(function () {
    // Halaman utama permintaan
    Route::get('/', [PermintaanController::class, 'index'])->name('permintaan.index');
    
    // API untuk data
    Route::get('/api/pegawai-by-timkerja/{id_timker}', [PermintaanController::class, 'getPegawaiByTimKerja']);
    Route::get('/api/pegawai-data/{id_pegawai}', [PermintaanController::class, 'getPegawaiData']);
    Route::post('/set-session', [PermintaanController::class, 'setSessionData'])->name('permintaan.set-session');
    
    // API untuk barang (INI YANG ERROR)
    Route::get('/api/barang-by-kategori/{id_kategori}', [PermintaanController::class, 'getBarangByKategori']);
    Route::post('/api/search-barang', [PermintaanController::class, 'searchBarang']);
    
    // Submit permintaan
    Route::post('/submit', [PermintaanController::class, 'submitPermintaan'])->name('permintaan.submit');
    
    // Riwayat (public access)
    Route::get('/riwayat', [PermintaanController::class, 'riwayatPermintaan'])->name('permintaan.riwayat');
    
    // Daftar Barang (public access)
    Route::get('/barang/daftar', [PermintaanController::class, 'daftarBarang'])->name('barang.daftar');
    Route::get('/api/barang/daftar', [PermintaanController::class, 'getDaftarBarang'])->name('api.barang.daftar');
    
    // API untuk data detail
    Route::get('/get-detail/{id}', [PermintaanController::class, 'getDetailPermintaan'])
         ->name('permintaan.get-detail');
    
    // Route alternatif untuk detail permintaan (untuk kompatibilitas)
    Route::get('/detail-data/{id}', [PermintaanController::class, 'getDetailPermintaan'])
         ->name('permintaan.detail.data');
});

// ===== PEMINJAMAN KENDARAAN ROUTES (Public Access) ====
Route::prefix('peminjaman')->name('peminjaman.')->group(function () {

    // Halaman form peminjaman kendaraan
    Route::get('/kendaraan', [PeminjamanKendaraanController::class, 'index'])
        ->name('kendaraan');

    // Submit form peminjaman kendaraan
    Route::post('/kendaraan', [PeminjamanKendaraanController::class, 'store'])
        ->name('kendaraan.store');

    // AJAX: Get pegawai by tim kerja
    Route::get('/kendaraan/get-pegawai', [PeminjamanKendaraanController::class, 'getPegawaiByTimKerja'])
        ->name('kendaraan.get-pegawai');
    
    // AJAX: Cek ketersediaan kendaraan berdasarkan tanggal
    Route::post('/kendaraan/get-available-vehicles', [PeminjamanKendaraanController::class, 'getAvailableVehiclesByDate'])
        ->name('kendaraan.get-available-vehicles');

});

// ===== PASSWORD RESET WITH OTP ROUTES =====
Route::get('/forgot-password', [ForgotPasswordOtpController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordOtpController::class, 'sendOtp'])->name('password.send.otp');

Route::get('/verify-otp', [ForgotPasswordOtpController::class, 'showOtpForm'])->name('password.otp.verify');
Route::post('/verify-otp', [ForgotPasswordOtpController::class, 'verifyOtp'])->name('password.otp.check');

Route::get('/reset-password', [ForgotPasswordOtpController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reset-password', [ForgotPasswordOtpController::class, 'resetPassword'])->name('password.reset');

// ===== GUEST ROUTES (Hanya untuk yang BELUM login) =====
Route::middleware('guest')->group(function () {
    // Login Routes
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'login');
    });

    // Register Routes
    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'showRegisterForm')->name('register');
        Route::post('/register', 'register');
        
        // AJAX validation routes (optional)
        Route::post('/check-username', 'checkUsername')->name('check.username');
        Route::post('/check-email', 'checkEmail')->name('check.email');
        Route::post('/check-nip', 'checkNip')->name('check.nip');
    });
});

// ===== AUTHENTICATED ROUTES USERS =====
Route::middleware('auth.check')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Profile Routes
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
        Route::post('/update', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/update-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    });
    
    // Untuk user yang sudah login, bisa akses permintaan dengan cara yang sama
    // (optional - jika ingin ada halaman khusus user yang login)
    
    // Route halaman detail (optional - bisa dihapus atau dipertahankan untuk akses langsung)
    Route::get('/permintaan/detail/{kode_permintaan}', [PermintaanController::class, 'detailPermintaan'])->name('permintaan.detail');
});

// ===== ADMIN ROUTES  =====
Route::middleware(['auth.check', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Admin Barang Management
    Route::get('/barang', [BarangAdminController::class, 'daftarbarang'])->name('barang.daftarbarang');
    Route::post('/barang/store', [BarangAdminController::class, 'store'])->name('barang.store');
    Route::put('/barang/{kode_barang}', [BarangAdminController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{kode_barang}', [BarangAdminController::class, 'destroy'])
    ->name('barang.destroy');
    Route::get('/barang/search/ajax', [BarangAdminController::class, 'searchAjax'])
    ->name('barang.search.ajax');
    Route::post('/barang/ajax-store', [BarangAdminController::class, 'ajaxStore'])
    ->name('barang.ajaxStore');
    Route::get('/barang/excel', [BarangAdminController::class, 'exportExcel'])->name('barang.excel');
    Route::get('/barang/pdf', [BarangAdminController::class, 'exportPdf'])->name('barang.pdf');

    //Admin Kendaraan Management
    Route::get('/kendaraan', [KendaraanAdminController::class, 'index'])
        ->name('kendaraan.index');

    Route::post('/kendaraan', [KendaraanAdminController::class, 'store'])
        ->name('kendaraan.store');

    Route::get('/kendaraan/{id}/edit', [KendaraanAdminController::class, 'edit'])
        ->name('kendaraan.edit');

    Route::put('/kendaraan/{id}', [KendaraanAdminController::class, 'update'])
        ->name('kendaraan.update');

    Route::delete('/kendaraan/{id}', [KendaraanAdminController::class, 'destroy'])
        ->name('kendaraan.destroy');

    Route::get('/supir/list', [KendaraanAdminController::class, 'getSupirList'])
        ->name('supir.list');

    Route::get('/kendaraan/list/aktif', [KendaraanAdminController::class, 'getKendaraanList'])
        ->name('kendaraan.list.aktif');

    // Validation routes
    Route::post('/validate/id-supir', [KendaraanAdminController::class, 'validateIdSupir'])
        ->name('validate.id-supir');

    Route::post('/validate/plat-nomor', [KendaraanAdminController::class, 'validatePlatNomor'])
        ->name('validate.plat-nomor');

    // Admin Permintaan Management
    Route::get('/permintaan', [PermintaanAdminController::class, 'index'])->name('permintaan.index');
    Route::post('/permintaan/update', [PermintaanAdminController::class, 'update'])->name('permintaan.update');
    Route::post('/permintaan/approve', [PermintaanAdminController::class, 'approve'])->name('permintaan.approve');
    Route::post('/permintaan/reject', [PermintaanAdminController::class, 'reject'])->name('permintaan.reject');

    // Admin Riwayat Permintaan
    Route::get('/riwayat-permintaan', [RiwayatAdminPermintaanController::class, 'index'])->name('riwayat.index');
    Route::post('/riwayat-permintaan/simpan-dokumen', [RiwayatAdminPermintaanController::class, 'simpanDokumen'])->name('riwayat.simpanDokumen');
    Route::get('/permintaan/{kode}/print', [RiwayatAdminPermintaanController::class, 'print'])->name('permintaan.print');

    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
    Route::get('/rekap/preview', [RekapController::class, 'preview'])->name('rekap.preview');
    Route::get('/rekap/excel', [RekapController::class, 'exportExcel'])->name('rekap.excel');
    Route::get('/rekap/pdf', [RekapController::class, 'exportPdf'])->name('rekap.pdf');

    // Admin Pegawai Management
    Route::get('/pegawai', [PegawaiAdminController::class, 'index'])->name('pegawai.index');
    Route::post('/pegawai/store', [PegawaiAdminController::class, 'store'])->name('pegawai.store');
    Route::get('/pegawai/{id}', [PegawaiAdminController::class, 'show'])->name('pegawai.show');
    Route::put('/pegawai/{id}', [PegawaiAdminController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{id}', [PegawaiAdminController::class, 'destroy'])->name('pegawai.destroy');
    Route::post('/pegawai/check-nip', [PegawaiAdminController::class, 'checkNip'])->name('pegawai.check-nip');
    Route::post('/pegawai/check-email', [PegawaiAdminController::class, 'checkEmail'])->name('pegawai.check-email');
    Route::get('/pegawai/get-data', [PegawaiAdminController::class, 'getData'])->name('pegawai.get-data');
    
    // Admin Role CRUD Management
    Route::post('/roles/store', [PegawaiAdminController::class, 'storeRole'])->name('roles.store');
    Route::put('/roles/{id}', [PegawaiAdminController::class, 'updateRole'])->name('roles.update');
    Route::delete('/roles/{id}', [PegawaiAdminController::class, 'destroyRole'])->name('roles.destroy');
    Route::post('/roles/check-name', [PegawaiAdminController::class, 'checkRoleName'])->name('roles.check-name');
    Route::get('/roles/options', [PegawaiAdminController::class, 'getRoleOptions'])->name('roles.options');

    // Admin Pegawai-Role Management (untuk assign role ke pegawai)
    Route::post('/pegawai/{id}/assign-role', [PegawaiAdminController::class, 'assignRoleToPegawai'])->name('pegawai.assign-role');
    Route::post('/pegawai/{id}/remove-role', [PegawaiAdminController::class, 'removeRoleFromPegawai'])->name('pegawai.remove-role');

    // Admin Peminjaman Kendaraan Management
     Route::get('/peminjaman', 
        [PeminjamanAdminController::class, 'index']
    )->name('peminjaman.index');

    Route::post('/peminjaman/approve', 
        [PeminjamanAdminController::class, 'approve']
    )->name('peminjaman.approve');

    Route::post('/peminjaman/reject', 
        [PeminjamanAdminController::class, 'reject']
    )->name('peminjaman.reject');

    Route::get('/peminjaman/riwayat', [PeminjamanAdminController::class, 'riwayat'])
        ->name('peminjaman.riwayat');

    Route::get('/peminjaman/{id}/edit', [PeminjamanAdminController::class, 'edit'])
        ->name('peminjaman.edit');

    Route::post('/peminjaman/update', [PeminjamanAdminController::class, 'update'])
        ->name('peminjaman.update');

    Route::get('/rekap-peminjaman-kendaraan',
        [RekapPeminjamanKendaraanController::class, 'index']
    )->name('rekap-peminjaman.index');

    Route::get('/rekap-peminjaman-kendaraan/preview',
        [RekapPeminjamanKendaraanController::class, 'preview']
    )->name('rekap-peminjaman.preview');

    // Admin Account & Password Management
    Route::get('/akun', [AdminAccountController::class, 'index'])->name('akun.index');
    Route::put('/akun/profile', [AdminAccountController::class, 'updateProfile'])->name('akun.update');
    Route::put('/akun/password', [AdminAccountController::class, 'updatePassword'])->name('akun.password');
}); 