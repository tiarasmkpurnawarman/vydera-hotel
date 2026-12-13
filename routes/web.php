<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\UserLoginController;
use App\Http\Controllers\FasilitasHotelController;
use App\Http\Controllers\FasilitasKamarController;
use App\Http\Controllers\PesanController;


// Frontend
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/rooms', [FrontendController::class, 'kamar']);
Route::get('/facilities', [FrontendController::class, 'fasilitas']);
Route::post('/getFasilitashById', [FrontendController::class, 'getFasilitashById']);

// kontak
Route::get('/kontak', [FrontendController::class, 'kontak']);

Route::middleware('IsPelanggan')->group(function () {
    Route::post('/kontak', [PesanController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/pesansaya', [PesanController::class, 'pesanSaya']);
    Route::patch('/pesansaya/{pesan}/baca', [PesanController::class, 'baca']);
    Route::post('/pesansaya/{pesan}/balas', [PesanController::class, 'balasPelanggan'])->middleware('throttle:30,1');
});

Route::middleware(['IsAdmin', 'OnlyAdmin'])->group(function () {
    Route::get('/pesan', [PesanController::class, 'index']);
    Route::put('/pesan/{pesan}/balas', [PesanController::class, 'balas']);
    Route::delete('/pesan/{pesan}', [PesanController::class, 'destroy']);
});

Route::get('/loginuser', [UserLoginController::class, 'index'])->name('login.pelanggan')->middleware('IsGuest');

// Backend
Route::get('/login', [LoginController::class, 'index'])->name('login.admin')->middleware('IsGuest');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('IsAdmin');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::get('/logout', [LoginController::class, 'logout']);

Route::middleware('IsAdmin')->group(function (){
    Route::middleware('OnlyAdmin')->group(function (){
        // Data User
        Route::get('/user', [UserController::class, 'index']);  
        Route::get('/user/create', [UserController::class, 'create']);
        Route::post('/user', [UserController::class, 'store']);
        Route::get('/user/edit/{user}', [UserController::class, 'edit']);
        Route::put('/user', [UserController::class, 'update']);
        Route::get('/user/delete/{user}', [UserController::class, 'destroy']);
    });

    // Data Kamar
    Route::get('/kamar', [KamarController::class, 'index']);
    // Tombol Detail Kamar
    Route::post('/getKamarById', [KamarController::class, 'getKamarById']);
    Route::middleware('OnlyAdmin')->group(function (){
        // Tombol Tambah Ruang
        Route::post('/ruang', [KamarController::class, 'tambahRuang']);
        Route::get('/fasilitaskamar/pilih/{id}', [FasilitasKamarController::class, 'pilihFasilitas']);
        Route::post('/pilihfasilitas', [FasilitasKamarController::class, 'simpanDetailFasilitas']);
        // Hapus Fasilitas
        Route::get('/kamar/hapusfasilitas/{id}',[KamarController::class,'hapusFasilitas']);
        // Hapus Ruang
        Route::get('/ruang/delete/{detail_kamar}', [KamarController::class, 'deleteRuang']);
        // Create Update Delete
        Route::get('/kamar/create', [KamarController::class, 'create']);
        Route::post('/kamar', [KamarController::class, 'store']);
        Route::get('/kamar/edit/{kamar}', [KamarController::class, 'edit']);
        Route::put('/kamar', [KamarController::class, 'update']);
        Route::get('/kamar/delete/{kamar}', [KamarController::class, 'destroy']);

        // Data Fasilitas Kamar
        Route::get('/fasilitaskamar', [FasilitasKamarController::class, 'index']);
        // Tombol Lihat Photo
        Route::post('/getFasilitasKamar', [FasilitasKamarController::class, 'getFasilitasKamar']);
        // Create Update Delete
        Route::get('/fasilitaskamar/create', [FasilitasKamarController::class, 'create']);
        Route::post('/fasilitaskamar', [FasilitasKamarController::class, 'store']);
        Route::get('/fasilitaskamar/edit/{fasilitas}', [FasilitasKamarController::class, 'edit']);
        Route::put('/fasilitaskamar', [FasilitasKamarController::class, 'update']);
        Route::get('/fasilitaskamar/delete/{fasilitas}', [FasilitasKamarController::class, 'destroy']);        
    });

    // Data Fasilitas Hotel 
    Route::get('/fasilitashotel', [FasilitasHotelController::class, 'index']);
    Route::middleware('OnlyAdmin')->group(function () {
        // Create Update Delete
        Route::get('/fasilitashotel/create', [FasilitasHotelController::class, 'create']);
        Route::post('/fasilitashotel', [FasilitasHotelController::class, 'store']);
        Route::get('/fasilitashotel/edit/{fasilitas}', [FasilitasHotelController::class, 'edit']);
        Route::put('/fasilitashotel', [FasilitasHotelController::class, 'update']);
        Route::get('/fasilitashotel/delete/{fasilitas}', [FasilitasHotelController::class, 'destroy']);
        // Tombol Ubah Status
        Route::get('/fasilitashotel/aktif/{id}', [FasilitasHotelController::class, 'ubahStatus']); 
    });
    // Tombol Untuk Melihat Photo
    Route::post('/getFasilitasHotel', [FasilitasHotelController::class, 'getFasilitasHotel']);

    // Data Pelanggan
    Route::get('/pelanggan', [PelangganController::class, 'index']);
    Route::get('/pelanggan/delete/{pelanggan}', [PelangganController::class, 'destroy'])->middleware('OnlyAdmin');

    // Data Tamu CRUD
    Route::get('/tamu', [TamuController::class, 'index']);
    Route::get('/tamu/create', [TamuController::class, 'create']);
    Route::post('/tamu', [TamuController::class, 'store']);
    Route::get('/tamu/edit/{tamu}', [TamuController::class, 'edit']);
    Route::put('/tamu', [TamuController::class, 'update']);
    Route::get('/tamu/delete/{tamu}', [TamuController::class, 'destroy']);

    // Proses Reservasi
    Route::get('/reservasi', [ReservasiController::class, 'index']);
    Route::get('/reservasi/checkin/{reservasi}', [ReservasiController::class, 'checkin']);
    Route::post('/reservasi/checkin', [ReservasiController::class, 'prosesCheckin']);
    Route::get('/reservasi/checkout/{reservasi}', [ReservasiController::class, 'checkout']);

    // Laporan
    Route::get('/laporan', [ReservasiController::class, 'laporan']);
});

// Pengguna/User/Pelanggan Interface
Route::get('/registeruser', [UserLoginController::class, 'registrasi']);
Route::post('/registeruser', [UserLoginController::class, 'prosesRegister']);
Route::post('/loginuser', [UserLoginController::class, 'authenticate']);
Route::get('/logoutuser', [UserLoginController::class, 'logout']);

// Melakukan Reservasi Pemesanan Kamar Hotel
Route::post('/cekkamar', [FrontendController::class, 'cekKamar']);
Route::middleware('IsPelanggan')->group(function (){
    Route::post('/pemesanan', [FrontendController::class, 'reservasi']);
    Route::post('/konfirmasi', [FrontendController::class, 'konfirmasi']);
    // Notifikasi Pesanan atau Riwayat Pemesanan
    Route::get('/getreservasi', [FrontendController::class, 'getReservasi']);
    Route::get('/bayarinvoice/{reservasi}', [FrontendController::class, 'bayarReservasi']);
    Route::post('/konfirmasibayar', [FrontendController::class, 'konfirmasiBayar']);
    Route::get('/cetakinvoice/{reservasi}', [FrontendController::class, 'cetakInvoice']);
    Route::get('/profil', [UserLoginController::class, 'profil']);
    Route::post('/profil', [UserLoginController::class, 'updateProfil']);
});

Route::middleware(['IsAdmin', 'OnlyAdmin'])->group(function () {
    Route::get('/pesan', [PesanController::class, 'index']);
    Route::delete('/pesan/{pesan}', [PesanController::class, 'destroy']);
});