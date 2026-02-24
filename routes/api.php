<?php

use App\Http\Controllers\Api\GymApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Gym POS & Attendance API
Route::prefix('gym')->group(function () {
    Route::get('/members/scan/{code}', [GymApiController::class, 'scanMember']);
    Route::get('/products', [GymApiController::class, 'getProducts']);
    Route::get('/packages', [GymApiController::class, 'getPackages']);
    Route::post('/transactions', [GymApiController::class, 'processTransaction']);
    Route::post('/attendance/scan', [GymApiController::class, 'processAttendance']);
});
