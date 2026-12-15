<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'account', ['register' => false])->name('login');
    Route::view('/register', 'account', ['register' => true])->name('register');
    Route::post('/login', [AccountController::class, 'login'])->middleware('throttle:6,1');
    Route::post('/register', [AccountController::class, 'register'])->middleware('throttle:6,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AccountController::class, 'logout']);
    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class)->middlewareFor(['show', 'edit', 'update', 'destroy'], 'can:manage,course');
});
