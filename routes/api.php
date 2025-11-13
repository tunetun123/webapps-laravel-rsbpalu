<?php

use App\Http\Controllers\AntrianController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/apm/antrian/dashboard', [AntrianController::class, 'getAntrianDashboard']);

Route::prefix('/apm/antrian')->group(function () {
    Route::get('poli', [AntrianController::class, 'getPoli']);
    Route::get('nomor-antrian/{kdDokter}', [AntrianController::class, 'getAntrian']);
    Route::post('cetak/{kdDokter}/{kdPoli}', [AntrianController::class, 'postAntrian']);
    Route::get('informasi/{kdDokter}', [AntrianController::class, 'getAntrianStatus']);
    Route::post('update/{id}', [AntrianController::class, 'updateAntrian']);
    Route::get('data/{kdDokter}', [AntrianController::class, 'getAntrianData']);
});
