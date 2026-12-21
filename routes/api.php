<?php

use App\Http\Controllers\Api\EmployeeApiController;
use Illuminate\Support\Facades\Route;

// REST API CRUD for Employees (no auth required for learning stage)
Route::apiResource('employees', EmployeeApiController::class)->names([
    'index' => 'api.employees.index',
    'store' => 'api.employees.store',
    'show' => 'api.employees.show',
    'update' => 'api.employees.update',
    'destroy' => 'api.employees.destroy',
]);

// Departments & Dependent Designations endpoints
Route::get('/departments', [EmployeeApiController::class, 'departments'])->name('api.departments.index');
Route::get('/departments/{department}/designations', [EmployeeApiController::class, 'designationsByDepartment'])->name('api.departments.designations');
