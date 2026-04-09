<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\PemilikKosController;
use App\Http\Controllers\PenghuniKosController;
use App\Http\Controllers\CalonPenghuniKosController;
use App\Http\Controllers\EmailController;

Route::get('/', function () {
    return view('welcome');
})->middleware('auth','is_pemilik_kos:pemilik kos');


Route::middleware(['guest'])->group(function () {
        
    Route::post('/', [SesiController::class, 'login']);
    Route::get('/register', [SesiController::class, 'getRegister'])->name('register');
    Route::post('/register', [SesiController::class, 'register']);
    Route::get('/welcome', [SesiController::class, 'welcome']);
    Route::get('/kirim-pengingat', [EmailController::class, 'sendPembayaranEmail']);
});

Route::middleware(['auth'])->group(function () {
    Route::match(['get', 'post'], '/logout', [SesiController::class, 'logout'])->name('logout');

    Route::get('/pemilik-kos', [SesiController::class, 'pemilik kos']);
    Route::get('/pemilik-kos/dashboard', [PemilikKosController::class, 'dashboardPemilik'])->name('pemilik.dashboard')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/transaksi', [PemilikKosController::class, 'transaksi'])->name('transaksi')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/transaksi/searchTransaksi', [PemilikKosController::class, 'searchTransaksi'])->name('searchTransaksi')->middleware('role:pemilik_kos');
    Route::post('/pemilik-kos/transaksi/approveTransaksi/{transaksi_id}', [PemilikKosController::class, 'approveTransaksi'])->name('approveTransaksi')->middleware('role:pemilik_kos');
    Route::post('/pemilik-kos/transaksi/rejectTransaksi/{transaksi_id}', [PemilikKosController::class, 'rejectTransaksi'])->name('rejectTransaksi')->middleware('role:pemilik_kos');
    // Route::put('/pemilik-kos/updateKamar/{id}', [PemilikKosController::class, 'updateKamar'])->name('updateKamar')->middleware('role:pemilik_kos');
    Route::delete('/pemilik-kos/deleteKamar/{id}', [PemilikKosController::class, 'deleteKamar'])->name('deleteKamar')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/tambahKamar/search', [PemilikKosController::class, 'search'])->name('search')->middleware('role:pemilik_kos');
    Route::post('/pemilik-kos/storeTambahAkun', [PemilikKosController::class, 'storeTambahAkun'])->name('storeTambahAkun')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/daftarAkun', [PemilikKosController::class, 'getDaftarAkun'])->name('getDaftarAkun')->middleware('role:pemilik_kos');
    Route::put('/pemilik-kos/updateAkun/{id}', [PemilikKosController::class, 'updateAkun'])->name('updateAkun')->middleware('role:pemilik_kos');
    Route::delete('/pemilik-kos/deleteAkun/{id}', [PemilikKosController::class, 'deleteAkun'])->name('deleteAkun')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/daftarAkun/search', [PemilikKosController::class, 'searchAkun'])->name('searchAkun')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/pendapatan', [PemilikKosController::class, 'pendapatan'])->name('pendapatan')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/unduhPendapatan', [PemilikKosController::class, 'unduhPendapatan'])->name('unduhPendapatan')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/pengeluaran', [PemilikKosController::class, 'pengeluaran'])->name('pengeluaran')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/unduhPengeluaran', [PemilikKosController::class, 'unduhPengeluaran'])->name('unduhPengeluaran')->middleware('role:pemilik_kos');
    Route::post('/pemilik-kos/storePengeluaran', [PemilikKosController::class, 'storePengeluaran'])->name('storePengeluaran')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/editPengeluaran/{id}', [PemilikKosController::class, 'editPengeluaran'])->name('editPengeluaran')->middleware('role:pemilik_kos');
    Route::put('/pemilik-kos/updatePengeluaran{id}', [PemilikKosController::class, 'updatePengeluaran'])->name('updatePengeluaran')->middleware('role:pemilik_kos');
    Route::delete('/pemilik-kos/deletePengeluaran/{id}', [PemilikKosController::class, 'deletePengeluaran'])->name('deletePengeluaran')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/tipeKamar', [PemilikKosController::class, 'tipeKamar'])->name('tipeKamar')->middleware('role:pemilik_kos');
    Route::post('/pemilik-kos/storeTipeKamar', [PemilikKosController::class, 'storeTipeKamar'])->name('storeTipeKamar')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/tambahKamar', [PemilikKosController::class, 'tambahKamar'])->name('tambahKamar')->middleware('role:pemilik_kos');
    // Route::get('/pemilik-kos/editKamar/{id}', [PemilikKosController::class, 'EditKamar'])->name('editKamar')->middleware('role:pemilik_kos');
    Route::patch('/pemilik-kos/updateKamar/{nomor_kamar}', [PemilikKosController::class, 'updateKamar'])->name('updateKamar')->middleware('role:pemilik_kos');

    Route::get('/pemilik-kos/kamarKos', [PemilikKosController::class, 'kamarKos'])->name('kamarKos')->middleware('role:pemilik_kos');
    Route::post('/pemilik-kos/storeTambahKamar', [PemilikKosController::class, 'storeTambahKamar'])->name('storeTambahKamar')->middleware('role:pemilik_kos');
    Route::get('/pemilik-kos/editTipeKamar/{id}', [PemilikKosController::class, 'editTipeKamar'])->name('editTipeKamar')->middleware('role:pemilik_kos');
    Route::put('/pemilik-kos/updateTipeKamar{id}', [PemilikKosController::class, 'updateTipeKamar'])->name('updateTipeKamar')->middleware('role:pemilik_kos');
    // Route::delete('/pemilik-kos/deleteAkun/{id}', [PemilikKosController::class, 'deleteAkun'])->name('deleteAkun')->middleware('role:pemilik_kos');
    Route::delete('/pemilik-kos/deleteKamar/{id}', [PemilikKosController::class, 'deleteKamar'])->name('deleteKamar')->middleware('role:pemilik_kos');

    Route::get('/penghuni-kos/dashboard', [PenghuniKosController::class, 'dashboardPenghuni'])->name('penghuni.dashboard')->middleware('role:penghuni_kos');
    Route::get('/penghuni-kos/pembayaran', [PenghuniKosController::class, 'pembayaranPenghuni'])->name('pembayaranPenghuni')->middleware('role:penghuni_kos');
    Route::post('/penghuni-kos/storePembayaran', [PenghuniKosController::class, 'storePembayaran'])->name('storePembayaran')->middleware('role:penghuni_kos');
    Route::get('/penghuni-kos/pembayaran/searchPembayaran', [PenghuniKosController::class, 'searchPembayaran'])->name('searchPembayaran')->middleware('role:penghuni_kos');
    
    Route::get('/pemilik-kos/unduhPembayaran', [PenghuniKosController::class, 'unduhPembayaran'])->name('unduhPembayaran')->middleware('role:penghuni_kos');
    
    Route::get('/calon-penghuni-kos/dashboard', [CalonPenghuniKosController::class, 'dashboardCalon'])->name('calon.dashboard')->middleware('role:calon_penghuni_kos');
    Route::get('/calon-penghuni-kos/pemesanan', [CalonPenghuniKosController::class, 'pemesananKamar'])->name('pemesananKamar')->middleware('role:calon_penghuni_kos');
    Route::post('/calon-penghuni-kos/storePemesanan', [CalonPenghuniKosController::class, 'storePemesanan'])->name('storePemesanan')->middleware('role:calon_penghuni_kos');
    
});