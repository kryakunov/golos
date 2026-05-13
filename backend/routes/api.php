<?php

use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\RecordsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['telegram.webapp'])->group(function () {
    Route::get('/me', [ProfileController::class, 'show']);
    Route::get('/records', [RecordsController::class, 'index']);
    Route::get('/records/{record}', [RecordsController::class, 'show']);
});
