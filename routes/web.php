<?php

use App\Http\Controllers\CustomPosController;
use App\Http\Controllers\MemberCardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

// Custom Gym Interface (API Based)
Route::middleware(['auth'])->group(function () {
    Route::get('/pos', [CustomPosController::class, 'index'])->name('pos.index');
    Route::get('/attendance', [CustomPosController::class, 'attendance'])->name('pos.attendance');
});

// Member Card Download
Route::get('/members/{id}/card', [MemberCardController::class, 'download'])->name('members.card.download');
Route::get('/members/{id}/card/preview', [MemberCardController::class, 'preview'])->name('members.card.preview');
