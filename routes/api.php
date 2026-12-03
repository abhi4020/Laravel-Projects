<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Partner\PartnerController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/orders', [OrderApiController::class, 'index']);

    Route::get('/orders/{id}', [OrderApiController::class, 'show']);

    Route::post(
        '/partner/update-location',
        [PartnerController::class, 'updateLocation']
    );

});



