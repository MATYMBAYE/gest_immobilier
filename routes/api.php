<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BienApiController;
use App\Http\Controllers\Api\ClientApiController;
use App\Http\Controllers\Api\VisiteApiController;
use App\Http\Controllers\Api\TransactionApiController;
use App\Http\Controllers\Api\DashboardApiController;
use Illuminate\Support\Facades\Route;

// ============================================================
// AUTHENTIFICATION
// ============================================================
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // ============================================================
    // DASHBOARD
    // ============================================================
    Route::get('/v1/dashboard', [DashboardApiController::class, 'index']);

    // ============================================================
    // BIENS
    // ============================================================
    Route::apiResource('/v1/biens', BienApiController::class);

    // Photos d'un bien
    Route::post('/v1/biens/{bien}/photos', function(\App\Models\Bien $bien, \Illuminate\Http\Request $request) {
        $request->validate(['photo' => 'required|image|max:2048']);
        $media = $bien->addMedia($request->file('photo'))->toMediaCollection('photos');
        return response()->json(['url' => $media->getUrl(), 'id' => $media->id], 201);
    });

    Route::delete('/v1/photos/{media}', function(\Spatie\MediaLibrary\MediaCollections\Models\Media $media) {
        $media->delete();
        return response()->json(['message' => 'Photo supprimée']);
    });

    // ============================================================
    // CLIENTS
    // ============================================================
    Route::apiResource('/v1/clients', ClientApiController::class);

    // ============================================================
    // VISITES
    // ============================================================
    Route::get('/v1/visites', [VisiteApiController::class, 'index']);
    Route::post('/v1/visites', [VisiteApiController::class, 'store']);
    Route::put('/v1/visites/{visite}', [VisiteApiController::class, 'update']);

    // ============================================================
    // TRANSACTIONS
    // ============================================================
    Route::get('/v1/transactions', [TransactionApiController::class, 'index']);
    Route::post('/v1/transactions', [TransactionApiController::class, 'store']);
});
