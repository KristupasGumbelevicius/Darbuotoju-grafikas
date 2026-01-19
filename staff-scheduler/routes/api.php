<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\ScheduleController;

Route::post('/register', [AuthController::class, 'register']); // jei nori - palik tik admin seeding ir išjunk registraciją
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Employees: tik admin
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('employees', EmployeeController::class);
    });

    // Schedules
    Route::get('/my-schedule', [ScheduleController::class, 'mySchedule']); // employee
    Route::middleware('planner')->group(function () { // admin + manager
        Route::get('/schedules', [ScheduleController::class, 'index']);
        Route::post('/schedules', [ScheduleController::class, 'store']);
        Route::get('/schedules/{schedule}', [ScheduleController::class, 'show']);
        Route::put('/schedules/{schedule}', [ScheduleController::class, 'update']);
    });

    // delete: tik admin
    Route::middleware('role:admin')->delete('/schedules/{schedule}', [ScheduleController::class, 'destroy']);
});
