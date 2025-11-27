<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\APIAuthController; 
use App\Http\Controllers\API\APIUsersController;

use App\Http\Controllers\API\APIMetricsController; 

Route::post('/login', [APIAuthController::class, 'login']);
Route::post('/registration', [APIAuthController::class, 'register']);

Route::middleware(['auth:sanctum'])->group(function () {

    Route::get('/profile', [APIUsersController::class, 'profile']);

    Route::get('/GetUsersGroups', [APIMetricsController::class, 'GetUsersGroups']);
    Route::get('/GetMetricsUsersGroups', [APIMetricsController::class, 'GetMetricsUsersGroups']);

    Route::post('/logout', [APIAuthController::class, 'logout']);

});

