<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', function () {
    return view('User::Auth.register');
})->name('user.register');
Route::get('/login', function () {
    return view('User::Auth.login');
})->name('user.login');