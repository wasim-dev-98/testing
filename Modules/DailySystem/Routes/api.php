<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Modules\User\Http\Controllers\AuthenticateController;

/*
|--------------------------------------------------------------------------
| API VERSION 1
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1')->group(function () {

    Route::prefix('user')->group(function () {

        /*
        | PUBLIC ROUTES
        */
        Route::post('/register', [AuthenticateController::class, 'register']);
        Route::post('/login', [AuthenticateController::class, 'login']);

        /*
        | PROTECTED ROUTES
        */
        Route::middleware('auth:sanctum')->group(function () {

            Route::post('/logout', [AuthenticateController::class, 'logout']);

            Route::get('/profile', function (Request $request) {
                return response()->json([
                    'user' => $request->user()
                ]);
            });

            Route::get('/test', function () {
                return response()->json([
                    'status' => true,
                    'message' => 'User module working (v1 protected)'
                ]);
            });

        });

    });

});