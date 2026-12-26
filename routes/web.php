
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\AuthController;

// Homepage
Route::get('/', function () {
    return view('home');
});

// Donor search
Route::get('/find-donor', [DonorController::class, 'search']);

// Donor registration - login required
Route::middleware('auth')->group(function () {
    Route::get('/register-donor', [DonorController::class, 'create']);
    Route::post('/register-donor', [DonorController::class, 'store']);
});

// User registration
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// User login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// User logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// My Donor Profile
Route::get('/my-donor-profile', [DonorController::class, 'myProfile']);
Route::put('/my-donor-profile', [DonorController::class, 'updateProfile']);