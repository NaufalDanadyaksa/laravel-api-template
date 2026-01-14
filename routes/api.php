<?php

use App\Http\Controllers\Api\UserApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('user')->group(function () {
    Route::post('/create', [UserApiController::class, 'createUser']);
    Route::get('/{id?}', [UserApiController::class, 'show']);
});
