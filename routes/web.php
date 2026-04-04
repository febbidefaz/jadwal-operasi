<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\JadwalJadopController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasienRajalController;
use App\Http\Controllers\PasienRanapController;
use App\Http\Controllers\PasienTemporaryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//!RUTE UNTUK MELIHAT JADWAL OK HARI INI
Route::get('jadwal', [JadwalController::class, 'lihat_jadwalok'])->name('lihat-jadwalok');

Route::middleware(['guest'])->group(function () {
    Route::get('login', [LoginController::class,'index'])->name('login');
    Route::post('login', [LoginController::class,'proses_login'])->name('proses-login');
});

Route::get('/',function(){
    return redirect()->route('lihat-jadwalok');
})->name('jadwal');
Route::get('home',function(){
    return redirect()->route('edit_jadwalok');
})->name('balik');

Route::middleware(['auth'])->group(function() {
    //!RUTE UNTUK MASUK KE HALAMAN ADMIN DAN PERAWAT
    Route::get('/admin', [AdminController::class,'index'])->middleware('userAkses:admin')->name('admin');
    Route::get('/admin/admin', [AdminController::class,'admin'])->middleware('userAkses:admin')
    ->name('admin');

    //!RUTE UNTUK TAMBAH JADWAL PASIEN RAWAT INAP
    Route::get('/halaman/tambah_jadwalok_ranap', [PasienRanapController::class,'tambah_jadwal_ranap'])
    ->name('tambah_jadwal_ranap');
    Route::post('/halaman/simpan_jadwalok_ranap/{id}', [PasienRanapController::class,'simpan_jadwalok_ranap'])
    ->name('simpan_jadwalok_ranap');
    
    //!RUTE UNTUK TAMBAH JADWAL PASIEN RAWAT JALAN
    Route::get('/halaman/tambah_jadwalok_rajal', [PasienRajalController::class,'tambah_jadwal_rajal'])
    ->name('tambah_jadwal_rajal');
    Route::post('/halaman/simpan_jadwalok_rajal/{id}', [PasienRajalController::class,'simpan_jadwalok_rajal'])
    ->name('simpan_jadwalok_rajal');

    //!RUTE UNTUK TAMBAH JADWAL PASIEN SEMENTARA
    Route::get('/halaman/tambah_jadwalok_temporary', [PasienTemporaryController::class,'tambah_jadwal_temporary'])
    ->name('tambah_jadwal_temporary');
    Route::post('/halaman/simpan_jadwalok_temporary/{id}', [PasienTemporaryController::class,'simpan_jadwalok_temporary'])
    ->name('simpan_jadwalok_temporary');
    Route::post('/halaman/simpan_tambah_pasien', [PasienTemporaryController::class,'simpan_tambah_pasien'])
    ->name('simpan_tambah_pasien');
    Route::post('/halaman/edit_pasien_sementara/{id}', [PasienTemporaryController::class,'edit_pasien_sementara'])
    ->name('edit_pasien_sementara');

    //!RUTE UNTUK MENGEDIT JADWAL OK
    Route::get('/halaman/edit_jadwalok', [JadwalController::class, 'edit_jadwalok'])->name('edit_jadwalok');
    Route::post('/updateJadwal/{id}',[JadwalController::class,'updateJadwal'])->name('updateJadwal');
    Route::post('/updateStatus/{id}',[JadwalController::class,'updateStatus'])->name('updateStatus');
    Route::delete('/hapusJadwal/{id}',[JadwalController::class,'hapusJadwal'])->name('hapusJadwal');
    Route::get('/halaman/tableAllPasien', [JadwalController::class, 'tableAllPasien'])->name('tableAllPasien');
    Route::post('/halaman/gantiId', [JadwalController::class, 'gantiId'])->name('gantiId');

    //!RUTE UNTUK TAMBAH LIHAT EDIT HAPUS DATA USER
    Route::get('/register',[AdminController::class,'register'])->name('register');
    Route::post('/register-proses',[AdminController::class,'register_proses'])->name('register-proses');
    Route::get('/ubahdata/{id}',[AdminController::class,'ubahdata'])->name('ubahdata');
    Route::post('/updatedata/{id}',[AdminController::class,'updatedata'])->name('updatedata');
    Route::delete('/delete/{id}',[AdminController::class,'delete'])->name('user.delete');

    //!RUTE UNTUK LOGOUT
    Route::get('/logout', [LoginController::class,'logout'])->name('logout');

    //RUTE UNTUK TAMBAH DARI JADWAL OPERASI YANG SUDAH DI INPUT DI BILLING
    Route::get('/tambah-jadwal-jadop', [JadwalJadopController::class, 'tambahJadwalJadop'])
    ->name('tambah_jadwal_jadop');
    Route::post('/inputJadwalOp', [JadwalJadopController::class, 'inputJadwal'])
    ->name('jadwal_jadop.InputJadwal');
    Route::post('/jadwal-op/selesai', [JadwalJadopController::class, 'setSelesai'])
    ->name('jadwal_jadop.selesai');
});


