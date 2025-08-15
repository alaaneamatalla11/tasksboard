<?php
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/reset-password/{token}', function ($token) {
    return response()->json([
        'message' => 'Reset password page placeholder',
        'token' => $token
    ]);
})->name('password.reset');
