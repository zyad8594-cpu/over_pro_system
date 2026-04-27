<?php

use App\Http\Controllers\Web\GroupController;
use App\Http\Controllers\Web\LevelController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\UniversityController;
use App\Http\Controllers\Web\SectionController;
use App\Http\Controllers\Web\StudentController;
use App\Http\Controllers\Web\AttendanceController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth:teacher'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

     // Resources
    Route::resource('universities', UniversityController::class);
    Route::resource('sections', SectionController::class);
    Route::resource('levels', LevelController::class);
    Route::resource('groups', GroupController::class);
    Route::resource('students', StudentController::class);
    Route::resource('attendances', AttendanceController::class);

    Route::post('/attendances/bulk', [AttendanceController::class, 'bulkStore'])->name('attendances.bulk');

    // Home
    Route::get('/', function () {
        return redirect('/dashboard');
    });
});


Route::get('/', function(){ return redirect()->route('login'); });
