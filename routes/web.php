<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TesFirestore;

//AKUN
use App\Http\Controllers\Akun\RegistrasiController;
use App\Http\Controllers\Akun\MasukController;

//WARGA
use App\Http\Controllers\Warga\BiodataController;
use App\Http\Controllers\Warga\DashboardController;
use App\Http\Controllers\Warga\AjukanSuratController;
use App\Http\Controllers\Warga\RiwayatSuratController;
use App\Http\Controllers\Warga\KeluargaController;

//RT
use App\Http\Controllers\RT\SuratRTController;

//RW
use App\Http\Controllers\RW\SuratRWController;


//KELURAHAN
use App\Http\Controllers\Kelurahan\DashboardKelurahan;
use App\Http\Controllers\Kelurahan\KependudukanController;
use App\Http\Controllers\Kelurahan\KelolaRTRWController;
use App\Http\Controllers\Kelurahan\RiwayatRTRWController;


Route::get('/', function () {
    return view('landing-pages');
});
Route::get('/preview', function () {
    return view('warga.previewTest');
});

Route::get('/coba_firebase', function () {
    return view('coba_firebase');
});

Route::get('/coba-firebase',[TesFirestore::class,'index'])->name('tesFirestore');

//WARGA
Route::middleware(['web', 'verified', 'role:warga'])->group(function () {
    Route::get('/warga/dashboard',[DashboardController::class,'tampilkanHalaman'])->name('dashboardWarga'); //DASHBOARD

    //BIODATA
    Route::get('/warga/biodata', [BiodataController::class, 'tampilkanHalaman'])->name('biodataWarga');
    Route::get('/warga/anggota/biodata/{uid}', [BiodataController::class, 'tampilkanBiodataKeluarga'])->name('biodataKeluarga');
    Route::get('/warga/biodata/edit/{uid}', [BiodataController::class,'editBiodata'])->name('formEditBiodata');
    Route::post('/warga/update-biodata/{uid}', [BiodataController::class, 'submitForm'])
    ->name('warga.updatedBiodata');

    //BIODATA

    //SURAT MENYURAT
    Route::get('/warga/ajukan-surat', [AjukanSuratController::class, 'tampilkanHalaman'])->name('ajukanSurat'); //MENAMPILKAN HALAMAN AJUKAN SURAT
    Route::post('/warga/ajukan-surat/preview', [AjukanSuratController::class, 'previewSurat'])->name('warga.ajukanSurat.preview'); //MENAMPILKAN PREVIEW SURAT
    Route::post('/warga/ajukan-surat/submit', [AjukanSuratController::class, 'submitForm'])->name('warga.ajukanSurat.submit'); //SUBMIT SURAT
    Route::get('/warga/ajukan-surat/cetak', [AjukanSuratController::class, 'cetakSurat'])->name('cetakSurat'); //CETAK SURAT
    Route::get('/warga/riwayat-surat', [RiwayatSuratController::class, 'tampilkanHalaman'])->name('warga.riwayatSurat'); //RIWAYAT SURAT MENYURAT
    Route::get('/warga/detail-surat/{suratUID}', [RiwayatSuratController::class, 'detailSurat'])->name('warga.detailSurat');
    Route::post('/surat/upload-signed/{id}', [RiwayatSuratController::class, 'uploadSigned'])->name('warga.surat.uploadSigned');
    Route::delete('/surat/hapus-surat/{suratUID}', [RiwayatSuratController::class, 'hapusSurat'])->name('warga.hapusSurat');
    //SURAT MENYURAT

    //KEKELUARGAAN
    Route::get('/warga/anggota-keluarga', [KeluargaController::class, 'anggotaKeluarga'])->name('warga.anggotaKeluarga');
    Route::get('/warga/kelola-keluarga', [KeluargaController::class, 'tambahKeluarga'])->name('warga.tambahKeluarga');
    Route::post('/keluarga/tambah', [KeluargaController::class, 'submitKeluarga'])->name('warga.keluarga.submit');
    Route::delete('/keluarga/{uid}/{nik}', [KeluargaController::class, 'deleteKeluarga'])
    ->name('keluarga.delete');


    //KEKELUARGAAN

});

//RT
Route::middleware(['web', 'verified', 'role:rt'])->group(function(){
    Route::get('/rt/suratMasuk', [SuratRTController::class, 'index'])->name('suratMasukRt');
    Route::get('/rt/detailSurat/{suratUID}', [SuratRTController::class, 'detailSurat'])->name('rt.detailSurat');
    Route::post('/surat/rt/acc/{suratUID}', [SuratRTController::class, 'accSurat'])->name('surat.rt.acc');
    Route::post('/surat/rt/tolak/{suratUID}', [SuratRTController::class, 'tolakSurat'])->name('surat.rt.tolak');

});

Route::middleware(['web', 'verified', 'role:rw'])->group(function(){
    Route::get('/rw/suratMasuk', [SuratRWController::class, 'index'])->name('suratMasukRw');
    Route::get('/rw/detailSurat/{suratUID}', [SuratRWController::class, 'detailSurat'])->name('rw.detailSurat');
    Route::post('/surat/rw/acc/{suratUID}', [SuratRWController::class, 'accSurat'])->name('surat.rw.acc');
    Route::post('/surat/rw/tolak/{suratUID}', [SuratRWController::class, 'tolakSurat'])->name('surat.rw.tolak');

});

//KELURAHAN
Route::middleware(['web', 'verified', 'role:kelurahan'])->group(function () {
    Route::get('/kelurahan/dashboard',[DashboardKelurahan::class,'tampilkanHalaman'])->name('dashboardKelurahan'); //DASHBOARD
    Route::get('/kelurahan/daftar-warga',[KependudukanController::class,'getWarga'])->name('daftarWarga'); //DAFTAR WARGA
    Route::get('/kelurahan/kepala-keluarga',[KependudukanController::class,'getKepalaKeluarga'])->name('kepalaKeluarga'); //DAFTAR WARGA
    Route::get('/kelurahan/detail-warga/{uid}',[KependudukanController::class,'detailWarga'])->name('detailWarga'); //DETAIL WARGA
    Route::get('kelurahan/warga/{field}/{value}', [KependudukanController::class, 'getJabatan'])->name('jabatanWarga'); //RTRWKEPALAKELUARGA
    Route::get('kelurahan/jabatan/rtaktif', [KependudukanController::class, 'halamanRT'])->name('halamanRT'); //RTRWKEPALAKELUARGA
    Route::get('kelurahan/jabatan/rwaktif', [KependudukanController::class, 'halamanRW'])->name('halamanRW'); //RTRWKEPALAKELUARGA
    
    Route::get('kelurahan/kelola/rtrw', [KelolaRTRWController::class, 'index'])->name('kelolaRTRW'); //RTRWKEPALAKELUARGA
    Route::get('/kelurahan/cari-warga', [KelolaRTRWController::class, 'cariWarga'])->name('cariWarga');
    
    Route::post('/kelurahan/simpan-rtrw', [KelolaRTRWController::class, 'simpanRTRW'])->name('simpanRTRW');
    Route::get('/kelurahan/simpan-rt-rw/cek', [KelolaRTRWController::class, 'cekRTRW']);
    Route::post('/kelurahan/clear-rtrw', [KelolaRTRWController::class, 'clearRTRW'])->name('kelurahan.clearRTRW');
    Route::get('kelurahan/riwayat-rtrw', [RiwayatRTRWController::class, 'index'])->name('riwayatRTRW');



});


Route::middleware('web')->group(function () {
    Route::get('/login', [MasukController::class, 'tampilkanForm'])->name('login');
    Route::post('/login', [MasukController::class, 'login'])->name('login.submit');
    Route::get('/logout', [MasukController::class, 'logout'])->name('logout');
});

// Register
Route::get('/register', [RegistrasiController::class,'tampilkanForm'])->name('register');
Route::post('/register', [RegistrasiController::class, 'submitForm'])->name('form.user.submit');


Route::get('/google-play', function () {
    return redirect()->away('https://play.google.com/store/apps/details?id=');
})->name('google-play');

Route::get('/tes', [TesFirestore::class,'index']);
