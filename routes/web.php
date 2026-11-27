
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Homepage
Route::redirect('/', '/login');

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    Route::get('/last-activity', function () {
        return view('last-activity');
    })->name('last-activity');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
