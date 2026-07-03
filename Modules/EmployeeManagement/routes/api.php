<?php

use Illuminate\Support\Facades\Route;
use Modules\EmployeeManagement\app\Http\Controllers\EmployeeManagementController;

/*
|--------------------------------------------------------------------------
| Employee Management API Routes
|--------------------------------------------------------------------------
| These routes are loaded by EmployeeManagementServiceProvider.
| All routes here are automatically prefixed with /api by Laravel's
| api route group (registered via install:api).
*/

Route::prefix('employees')->group(function () {
    Route::get('/',       [EmployeeManagementController::class, 'index']);    // GET  /api/employees (+ ?phone=)
    Route::post('/',      [EmployeeManagementController::class, 'store']);    // POST /api/employees
    Route::get('/{id}',   [EmployeeManagementController::class, 'show']);     // GET  /api/employees/{id}
    Route::put('/{id}',   [EmployeeManagementController::class, 'update']);   // PUT  /api/employees/{id}
    Route::delete('/{id}',[EmployeeManagementController::class, 'destroy']);  // DEL  /api/employees/{id}
});
