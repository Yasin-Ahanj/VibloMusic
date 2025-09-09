<?php

use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\FriendsController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MusicLogController;
use App\Http\Controllers\TelegramController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/friends/get', [FriendsController::class, 'index']);
    Route::get('/log/last-five', [MusicLogController::class, 'getLastFiveMusic']);
    Route::get('/archives/count', [ArchiveController::class, 'count']);
    Route::get('/likes/count', [LikeController::class, 'count']);
    Route::get('/archives/list', [ArchiveController::class, 'list']);
});


Route::post('/webhook', [TelegramController::class, 'webhook']);
Route::post('/login', [UserController::class, 'login']);
