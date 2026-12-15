<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('throttle:6,1');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit')->middleware('throttle:6,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::view('/admin', 'admin.dashboard')->middleware('role:admin')->name('admin.dashboard');
    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class)->middlewareFor(['show', 'edit', 'update', 'destroy'], 'can:manage-course,course');
});
