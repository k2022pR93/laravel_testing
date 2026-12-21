<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Dashboard (Simple home page - no login required)
Route::get('/', [HomeController::class, 'index'])->name('dashboard');

// Employee Export & Import (placed before resource routes so paths don't match {employee})
Route::get('/employees/export', [EmployeeController::class, 'export'])->name('employees.export');
Route::get('/employees/import', [EmployeeController::class, 'importForm'])->name('employees.import');
Route::post('/employees/import', [EmployeeController::class, 'import'])->name('employees.import.store');
Route::get('/employees/import/sample', [EmployeeController::class, 'sampleCsv'])->name('employees.import.sample');

// Employee CRUD & Profile + Resume Download
Route::resource('employees', EmployeeController::class);
Route::get('/employees/{employee}/photo', [EmployeeController::class, 'showPhoto'])->name('employees.photo');
Route::get('/employees/{employee}/resume', [EmployeeController::class, 'downloadResume'])->name('employees.resume');

// Departments (Categories) & Designations (Subcategories)
Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

Route::post('/designations', [DepartmentController::class, 'storeDesignation'])->name('designations.store');
Route::put('/designations/{designation}', [DepartmentController::class, 'updateDesignation'])->name('designations.update');
Route::delete('/designations/{designation}', [DepartmentController::class, 'destroyDesignation'])->name('designations.destroy');

// Events, Activity Logs & Queue Jobs
Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity.index');
Route::post('/activity-logs/run-jobs', [ActivityLogController::class, 'runJobs'])->name('activity.run-jobs');
Route::delete('/activity-logs/clear', [ActivityLogController::class, 'clear'])->name('activity.clear');
