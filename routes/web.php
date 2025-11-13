<?php

use App\Http\Controllers\BpjsBiometricController;
use App\Http\Controllers\DaftarPoliController;
use App\Http\Controllers\HomeApmController;
use App\Http\Controllers\InformedConsentRajalController;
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



Route::get('/persetujuan/rajal/informed-consent', [InformedConsentRajalController::class, 'index']);
Route::post('/persetujuan/rajal/informed-consent', [InformedConsentRajalController::class, 'store']);


Route::get('/apm', [HomeApmController::class, 'index']);
Route::get('/apm/daftar-poliklinik', [DaftarPoliController::class, 'index']);
Route::post('/apm/daftar-poliklinik', [DaftarPoliController::class, 'cekIdentitas']);
Route::get('/apm/daftar-poliklinik/daftar', [DaftarPoliController::class, 'create']);
Route::get('/apm/antrian/cetak', function () {
    return view('antrian.index', [
        'title' => 'Cetak Nomor Antrian'
    ]);
});
Route::get('/apm/antrian/dashboard', function () {
    return view('antrian.dashboard', [
        'title' => 'Dashboard Antrian'
    ]);
});
Route::get('/apm/antrian/panggil', function () {
    return view('antrian.panggil', [
        'title' => 'Pemanggilan Antrian'
    ]);
});
Route::get('/apm/bpjs/biometric/scan', [BpjsBiometricController::class, 'index']);
Route::post('/apm/bpjs/biometric/verify', [BpjsBiometricController::class, 'verify']);
Route::post('/apm/bpjs/biometric/register', [BpjsBiometricController::class, 'register']);
