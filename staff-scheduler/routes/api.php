<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\MessageController;
use App\Models\User;

Route::post('/register', [AuthController::class, 'register']); 
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);


    Route::middleware('role:admin')->group(function () {
        Route::apiResource('employees', EmployeeController::class);
    });

    // Gauti visus darbuotojus (visiems su planner role)
    Route::middleware('planner')->get('/employees', [EmployeeController::class, 'index']);

    // Schedules
    Route::get('/my-schedule', [ScheduleController::class, 'mySchedule']); // employee
    Route::get('/my-monthly', [ScheduleController::class, 'myMonthlySchedule']); // employee - mėnesio grafikas
    
    Route::middleware('planner')->group(function () { // admin + manager
        Route::get('/schedules', [ScheduleController::class, 'index']);
        Route::get('/schedules/monthly-all', [ScheduleController::class, 'monthlyScheduleAll']); // viso mėnesio grafikas
        Route::get('/schedules/monthly/{employee}', [ScheduleController::class, 'monthlySchedule']); // konkrečiam darbuotojui
        Route::post('/schedules', [ScheduleController::class, 'store']);
        Route::post('/schedules/generate-monthly-batch', [ScheduleController::class, 'generateMonthlyScheduleBatch']); // generuoti visiems mėnesiui
        Route::post('/schedules/generate-monthly', [ScheduleController::class, 'generateMonthlySchedule']); // generuoti konkrečiam
        Route::get('/schedules/{schedule}', [ScheduleController::class, 'show']);
        Route::put('/schedules/{schedule}', [ScheduleController::class, 'update']);
        Route::delete('/schedules/clear-monthly', [ScheduleController::class, 'clearMonthlySchedules']); // išvalyti mėnesio grafikus
    });

    // delete:
    Route::middleware('role:admin')->delete('/schedules/{schedule}', [ScheduleController::class, 'destroy']);

    // Messages
    Route::prefix('messages')->group(function () {
        Route::get('/conversations', [MessageController::class, 'getConversations']);
        Route::get('/unread-count', [MessageController::class, 'getUnreadCount']);
        Route::get('/recipients', [MessageController::class, 'getRecipients']);
        Route::get('/{userId}', [MessageController::class, 'getMessages']);
        Route::post('/send', [MessageController::class, 'sendMessage']);
    });
});
