<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Modules\User\Http\Controllers\AuthenticateController;

Route::prefix('v1')->group(function () {

    Route::prefix('user')->group(function () {

        // PUBLIC ROUTES
        Route::post('/register', [AuthenticateController::class, 'register'])
            ->name('v1.user.register');

        Route::post('/login', [AuthenticateController::class, 'login'])
            ->name('v1.user.login');

        // PROTECTED ROUTES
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