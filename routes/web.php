<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

// All admin routes are protected by the 'auth' middleware
Route::middleware('auth')->group(function () {
    
    // Redirect dashboard to the employee list
    Route::get('/dashboard', [EmployeeController::class, 'index'])->name('dashboard');

    // Employee routes (list, create, store, show)
    Route::resource('employees', EmployeeController::class);

    // --- ADD THESE NEW ROUTES ---
    Route::get('/logs', [AttendanceController::class, 'logs'])->name('attendance.logs');
    // Route for the Check In button
    Route::post('/attendance/check-in/{employee}', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');

    // Route for the Check Out button
    Route::post('/attendance/check-out/{employee}', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');
    // --- END NEW ROUTES ---
    
    

    // Profile routes from Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';