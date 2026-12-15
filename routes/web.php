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
    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::get('/students/{student}/delete', [StudentController::class, 'delete'])->name('students.delete');
    Route::resource('students', StudentController::class);
    Route::get('/courses/{course}/delete', [CourseController::class, 'delete'])->name('courses.delete')->middleware('can:manage-course,course');
    Route::resource('courses', CourseController::class)->middlewareFor(['show', 'edit', 'update', 'destroy'], 'can:manage-course,course');
});
