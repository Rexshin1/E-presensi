<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\LokasiKantorController;
use App\Http\Controllers\AuthController;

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

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

// Route untuk Web Absensi (Karyawan)
Route::middleware('auth')->group(function () {
    Route::get('/absen', [AbsensiController::class, 'create'])->name('absen.create');
    Route::post('/absen', [AbsensiController::class, 'store'])->name('absen.store');
});

// Route untuk Dashboard Rekap Absensi (Admin)
Route::get('/admin/dashboard', [AbsensiController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/absensi', [AbsensiController::class, 'index'])->name('admin.absensi.index');

// Master Data (Admin)
Route::get('/admin/master-data', [MasterDataController::class, 'index'])->name('admin.master-data.index');
Route::get('/admin/departemen', [DepartemenController::class, 'index'])->name('admin.departemen.index');
Route::post('/admin/departemen', [DepartemenController::class, 'store'])->name('admin.departemen.store');
Route::put('/admin/departemen/{departemen}', [DepartemenController::class, 'update'])->name('admin.departemen.update');
Route::delete('/admin/departemen/{departemen}', [DepartemenController::class, 'destroy'])->name('admin.departemen.destroy');
Route::get('/admin/karyawan', [KaryawanController::class, 'index'])->name('admin.karyawan.index');
Route::post('/admin/karyawan', [KaryawanController::class, 'store'])->name('admin.karyawan.store');
Route::put('/admin/karyawan/{user}', [KaryawanController::class, 'update'])->name('admin.karyawan.update');
Route::delete('/admin/karyawan/{user}', [KaryawanController::class, 'destroy'])->name('admin.karyawan.destroy');
Route::get('/admin/lokasi-kantor', [LokasiKantorController::class, 'index'])->name('admin.lokasi-kantor.index');
Route::post('/admin/lokasi-kantor', [LokasiKantorController::class, 'store'])->name('admin.lokasi-kantor.store');
Route::put('/admin/lokasi-kantor/{lokasiKantor}', [LokasiKantorController::class, 'update'])->name('admin.lokasi-kantor.update');
Route::delete('/admin/lokasi-kantor/{lokasiKantor}', [LokasiKantorController::class, 'destroy'])->name('admin.lokasi-kantor.destroy');
Route::patch('/admin/lokasi-kantor/{lokasiKantor}/set-active', [LokasiKantorController::class, 'setActive'])->name('admin.lokasi-kantor.set-active');

