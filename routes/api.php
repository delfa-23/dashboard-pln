<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PekerjaanController as ApiPekerjaanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/ping', function () {
    return response()->json([
        'status' => 'API CONNECTED',
    ]);
});

Route::middleware('auth:sanctum')->get('/pekerjaan', [ApiPekerjaanController::class, 'index']);

Route::get('/test-login', function () {
    $user = \App\Models\User::first();

    return [
        'class' => get_class($user),
        'traits' => class_uses_recursive($user),
        'hasCreateToken' => method_exists($user, 'createToken'),
    ];
});
