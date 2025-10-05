<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\BlockchainRecordController;

/*
|--------------------------------------------------------------------------
| Health check
|--------------------------------------------------------------------------
*/
Route::get('/ping', fn() => response()->json(['message' => 'pong']));

/*
|--------------------------------------------------------------------------
| Organizations
|--------------------------------------------------------------------------
*/
Route::apiResource('organizations', OrganizationController::class);

/*
|--------------------------------------------------------------------------
| Users
|--------------------------------------------------------------------------
*/
Route::apiResource('users', UserController::class);
Route::get('/users/wallet/{wallet}', [UserController::class, 'findByWallet']);

/*
|--------------------------------------------------------------------------
| Certificates
|--------------------------------------------------------------------------
*/
Route::apiResource('certificates', CertificateController::class);

/*
|--------------------------------------------------------------------------
| Requests (zahtevi za sertifikat)
|--------------------------------------------------------------------------
*/
Route::get('/requests', [RequestController::class, 'index']);
Route::post('/requests', [RequestController::class, 'store']);
Route::get('/requests/{id}', [RequestController::class, 'show']);
Route::put('/requests/{id}', [RequestController::class, 'update']);
Route::patch('/requests/{id}', [RequestController::class, 'update']); // PATCH podrška
Route::delete('/requests/{id}', [RequestController::class, 'destroy']);

// ✅ Posebna ruta za izdavanje sertifikata na osnovu zahteva
Route::post('/requests/{id}/issue', [RequestController::class, 'issue']);

/*
|--------------------------------------------------------------------------
| Blockchain Records (evidencija izdatih NFT sertifikata)
|--------------------------------------------------------------------------
*/
Route::apiResource('blockchain-records', BlockchainRecordController::class);
