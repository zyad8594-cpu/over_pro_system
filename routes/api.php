<?php

/* use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\UniversityController;
use App\Http\Controllers\Api\SectionController;
use App\Http\Controllers\Api\LevelController;
use App\Http\Controllers\Api\GroupController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\AttendanceController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // Resources
    Route::apiResource('universities', UniversityController::class);
    Route::apiResource('sections', SectionController::class);
    Route::apiResource('levels', LevelController::class);
    Route::apiResource('groups', GroupController::class);
    Route::apiResource('students', StudentController::class);
    Route::apiResource('attendances', AttendanceController::class);

    // Additional Routes
    Route::get('/students/academic/{academicNumber}', [StudentController::class, 'findByAcademicNumber']);
    Route::post('/attendances/bulk', [AttendanceController::class, 'bulkStore']);
    Route::get('/attendances/date/{date}', [AttendanceController::class, 'getByDate']);
    Route::get('/attendances/statistics', [AttendanceController::class, 'statistics']);
});
 */

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\UniversityController;
use App\Http\Controllers\Api\SectionController;
use App\Http\Controllers\Api\LevelController;
use App\Http\Controllers\Api\GroupController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\AttendanceController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // Resources
    Route::apiResource('universities', UniversityController::class);
    Route::apiResource('sections', SectionController::class);
    Route::apiResource('levels', LevelController::class);
    Route::apiResource('groups', GroupController::class);
    Route::apiResource('students', StudentController::class);
    Route::apiResource('attendances', AttendanceController::class);

    // Additional Routes للـ Views
    Route::get('/universities/{university}/sections', [UniversityController::class, 'getSections']);
    Route::get('/sections/{section}/levels', [SectionController::class, 'getLevels']);
    Route::get('/levels/{level}/groups', [LevelController::class, 'getGroups']);
    Route::get('/groups/{group}/students', [GroupController::class, 'getStudents']);

    // Additional Routes
    Route::get('/students/academic/{academicNumber}', [StudentController::class, 'findByAcademicNumber']);
    Route::post('/attendances/bulk', [AttendanceController::class, 'bulkStore']);
    Route::get('/attendances/date/{date}', [AttendanceController::class, 'getByDate']);
    Route::get('/attendances/statistics', [AttendanceController::class, 'statistics']);
});
