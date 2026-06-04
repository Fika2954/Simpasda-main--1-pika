<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminWebController;
use App\Http\Controllers\KurirWebController;
use App\Http\Controllers\JenisSampahWebController;
use App\Http\Controllers\JadwalWebController;
use App\Http\Controllers\NasabahWebController;
use App\Http\Controllers\SetorSampahWebController; 
use App\Http\Controllers\MasterJadwalRutinController;
use App\Http\Controllers\OperasionalWebController;

Route::get('/', function () {
    return redirect('/admin/login');
});

Route::prefix('admin')->group(function () {

    Route::get(
        '/login',
        [AdminWebController::class, 'showLogin']
    )->name('login');

    Route::post(
        '/login',
        [AdminWebController::class, 'login']
    );

    Route::middleware('auth')->group(function () {

        Route::get(
            '/dashboard',
            [AdminWebController::class, 'dashboard']
        );

        Route::post(
            '/logout',
            [AdminWebController::class, 'logout']
        );

        Route::resource(
            'kurir',
            KurirWebController::class
        );

        Route::resource(
            'jenis-sampah',
            JenisSampahWebController::class
        );

        Route::resource(
            'jadwal',
            JadwalWebController::class
        );

        // ========================================================
        // MASTER JADWAL RUTIN (SINKRON DI SINI)
        // ========================================================
        Route::resource('master-jadwal', MasterJadwalRutinController::class)->names([
            'index'   => 'master-jadwal.index',
            'create'  => 'master-jadwal.create',
            'store'   => 'master-jadwal.store',
            'destroy' => 'master-jadwal.destroy',
        ]);

        // Halaman setor sampah untuk web admin
        Route::get(
            '/setor-sampah',
            [SetorSampahWebController::class, 'index']
        )->name('admin.setor.index');

        // ========================================================
        // NASABAH MANAGEMENT (SUDAH DISINKRONKAN DENGAN FITUR CETAK)
        // ========================================================
        Route::get(
            '/nasabah',
            [NasabahWebController::class, 'index']
        )->name('admin.nasabah.index'); // Tambah nama rute index

        // 🖨️ FITUR BARU: Rute Cetak QR Code Siap Tempel di Rumah Nasabah
        Route::get(
            '/nasabah/{id}/print-qr',
            [NasabahWebController::class, 'printQr']
        )->name('admin.nasabah.print-qr');

        // tambah data nasabah
        Route::get(
        '/nasabah/create',
        [NasabahWebController::class, 'create']
        )->name('admin.nasabah.create');

        Route::post(
        '/nasabah/store',
        [NasabahWebController::class, 'store']
        )->name('admin.nasabah.store');

        Route::get(
            '/nasabah/{id}',
            [NasabahWebController::class, 'show']
        );

        // edit data nasabah
        Route::get(
            '/nasabah/{id}/edit',
            [NasabahWebController::class, 'edit']
        )->name('admin.nasabah.edit');

        Route::put(
            '/nasabah/{id}',
            [NasabahWebController::class, 'update']
        )->name('admin.nasabah.update');

        Route::post(
            '/nasabah/{id}/approve',
            [NasabahWebController::class, 'approve']
        );

        Route::delete(
            '/nasabah/{id}',
            [NasabahWebController::class, 'destroy']
        );

        // Status nasabah
        Route::post(
            '/nasabah/{id}/status',
            [NasabahWebController::class, 'updateStatus']
        );

        // Tambah data nasabah
        Route::get(
            '/nasabah/create',
            [NasabahWebController::class, 'create']
        )->name('admin.nasabah.create');

        Route::post(
            '/nasabah/store',
            [NasabahWebController::class, 'store']
        )->name('admin.nasabah.store');


        // ================= OPERASIONAL =================
        Route::get(
            '/operasional',
            [OperasionalWebController::class, 'index']
        )->name('admin.operasional.index');

        Route::post(
            '/operasional',
            [OperasionalWebController::class, 'store']
        )->name('admin.operasional.store');

        Route::get(
            '/operasional/export-pdf',
            [OperasionalWebController::class, 'exportPdf']
        )->name('admin.operasional.export-pdf');


    });
});