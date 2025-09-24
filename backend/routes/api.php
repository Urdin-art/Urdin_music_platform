<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ConfigurationController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\PlaylistController;
use App\Http\Controllers\Api\SongController;
use App\Http\Controllers\Api\StatisticController;
use App\Http\Controllers\Api\ThemeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/contact', [ContactController::class, 'store']);

Route::post('/statistics', [StatisticController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/statistics', [StatisticController::class, 'index']);
    Route::delete('/statistics', [StatisticController::class, 'reset']);
    Route::apiResource('songs', SongController::class);
    Route::apiResource('playlists', PlaylistController::class);
    Route::apiResource('configurations', ConfigurationController::class);
    Route::apiResource('themes', ThemeController::class);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
