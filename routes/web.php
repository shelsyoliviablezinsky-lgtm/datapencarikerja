
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PencariKerjaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA / LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', [PencariKerjaController::class, 'landing'])
    ->name('landing');


/*
|--------------------------------------------------------------------------
| LOGIN DAN REGISTER
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Halaman Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Proses Login
    Route::post('/login', [AuthController::class, 'login'])
        ->name('loginproses');

    // Halaman Buat Akun
    Route::get('/buat-akun', [AuthController::class, 'showRegister'])
        ->name('register');

    // Proses Buat Akun
    Route::post('/buat-akun', [AuthController::class, 'register'])
        ->name('registerproses');

});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| CEK NIK
|--------------------------------------------------------------------------
*/

Route::get('/cek-nik', [PencariKerjaController::class, 'formCekNik'])
    ->name('ceknik');

Route::post('/cek-nik', [PencariKerjaController::class, 'cekNik'])
    ->name('ceknikproses');


/*
|--------------------------------------------------------------------------
| DASHBOARD DAN PENDAFTARAN PENCARI KERJA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])
    ->prefix('akun')
    ->name('user.')
    ->group(function () {

        // Dashboard User
        Route::get('/dashboard', [PencariKerjaController::class, 'dashboardUser'])
            ->name('dashboard');

        // Formulir Pendaftaran
        Route::get('/pendaftaran/create', [PencariKerjaController::class, 'create'])
            ->name('pencari.create');

        // Simpan Pendaftaran
        Route::post('/pendaftaran', [PencariKerjaController::class, 'store'])
            ->name('pencari.store');

        // Detail Pendaftaran
        Route::get('/pendaftaran/{pencari}', [PencariKerjaController::class, 'showUser'])
            ->name('pencari.show');

        // Bukti Pendaftaran
        Route::get('/pendaftaran/{pencari}/bukti', [PencariKerjaController::class, 'buktiUser'])
            ->name('pencari.bukti');

        // Bagikan Bukti Melalui WhatsApp
        Route::get('/pendaftaran/{pencari}/whatsapp', [PencariKerjaController::class, 'whatsappUser'])
            ->name('pencari.whatsapp');

    });


/*
|--------------------------------------------------------------------------
| DASHBOARD DAN PENGELOLAAN DATA PETUGAS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // Dashboard Petugas
        Route::get('/dashboard', [PencariKerjaController::class, 'dashboardPetugas'])
            ->name('dashboard');

        // Daftar Seluruh Pendaftar
        Route::get('/data-pendaftar', [PencariKerjaController::class, 'index'])
            ->name('pencari.index');

        // Detail Data Pendaftar
        Route::get('/data-pendaftar/{pencari}', [PencariKerjaController::class, 'show'])
            ->name('pencari.show');

        // Edit Data Pendaftar
        Route::get('/data-pendaftar/{pencari}/edit', [PencariKerjaController::class, 'edit'])
            ->name('pencari.edit');

        // Update Data Pendaftar
        Route::put('/data-pendaftar/{pencari}', [PencariKerjaController::class, 'update'])
            ->name('pencari.update');

        // Hapus Data Pendaftar
        Route::delete('/data-pendaftar/{pencari}', [PencariKerjaController::class, 'destroy'])
            ->name('pencari.destroy');

        // Verifikasi Status Pendaftaran
        Route::patch('/data-pendaftar/{pencari}/status', [PencariKerjaController::class, 'updateStatus'])
            ->name('pencari.status');

        // Bukti Pendaftaran
        Route::get('/data-pendaftar/{pencari}/bukti', [PencariKerjaController::class, 'bukti'])
            ->name('pencari.bukti');

        // Bagikan Bukti Melalui WhatsApp
        Route::get('/data-pendaftar/{pencari}/whatsapp', [PencariKerjaController::class, 'whatsapp'])
            ->name('pencari.whatsapp');

    });
