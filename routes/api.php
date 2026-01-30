<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Auth related routes
Route::post('/employee/register', [AuthController::class, 'registerEmployee']);
Route::post('/employee/login', [AuthController::class, 'loginEmployee']);
Route::post('/company/login', [AuthController::class, 'loginCompany']);


// Public route (No Middleware)
Route::get('/employees/all', [EmployeeController::class, 'showAllPublic']);

// Protected routes (Company only)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/company/employees', [EmployeeController::class, 'index']);
    Route::post('/company/employees', [EmployeeController::class, 'store']);
    Route::put('/company/employees/{id}', [EmployeeController::class, 'update']);
    Route::delete('/company/employees/{id}', [EmployeeController::class, 'destroy']);
});
