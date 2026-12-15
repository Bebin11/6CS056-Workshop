<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home');
use App\Models\Student;

Route::get('/students', function () {
    return view('index', ['list' => 'students', 'records' => Student::orderBy('id')->get()]);
})->name('students.index');
Route::get('/students/create', function () {
    $student = new Student;

    return view('record', ['list' => 'students', 'item' => $student, 'editing' => true]);
})->name('students.create');
Route::post('/students', function (Request $request) {
    $student = new Student;
    $student->fill($request->validate($student->rules()));
    $student->save();

    return redirect('/students/'.$student->id)->with('notice', 'Student saved.');
})->name('students.store');
Route::get('/students/{student}', function (Student $student) {
    return view('record', ['list' => 'students', 'item' => $student, 'editing' => false]);
})->name('students.show');
Route::get('/students/{student}/edit', function (Student $student) {
    return view('record', ['list' => 'students', 'item' => $student, 'editing' => true]);
})->name('students.edit');
Route::put('/students/{student}', function (Request $request, Student $student) {
    $student->fill($request->validate($student->rules()));
    $student->save();

    return redirect('/students/'.$student->id)->with('notice', 'Student saved.');
})->name('students.update');
Route::delete('/students/{student}', function (Student $student) {
    $student->delete();

    return redirect('/students')->with('notice', 'Student deleted.');
})->name('students.destroy');
use App\Http\Controllers\StudentController;
use App\Models\Course;

Route::get('/courses', function () {
    return view('index', ['list' => 'courses', 'records' => Course::orderBy('id')->get()]);
})->name('courses.index');
Route::get('/courses/create', function () {
    $course = new Course;

    return view('record', ['list' => 'courses', 'item' => $course, 'editing' => true]);
})->name('courses.create');
Route::post('/courses', function (Request $request) {
    $course = new Course;
    $course->fill($request->validate($course->rules()));
    $course->save();

    return redirect('/courses/'.$course->id)->with('notice', 'Course saved.');
})->name('courses.store');
Route::get('/courses/{course}', function (Course $course) {
    return view('record', ['list' => 'courses', 'item' => $course, 'editing' => false]);
})->name('courses.show');
Route::get('/courses/{course}/edit', function (Course $course) {
    return view('record', ['list' => 'courses', 'item' => $course, 'editing' => true]);
})->name('courses.edit');
Route::put('/courses/{course}', function (Request $request, Course $course) {
    $course->fill($request->validate($course->rules()));
    $course->save();

    return redirect('/courses/'.$course->id)->with('notice', 'Course saved.');
})->name('courses.update');
Route::delete('/courses/{course}', function (Course $course) {
    $course->delete();

    return redirect('/courses')->with('notice', 'Course deleted.');
})->name('courses.destroy');

Route::get('/student-form', [StudentController::class, 'showForm'])->name('student.form');
Route::post('/student-form', [StudentController::class, 'submitForm'])->name('student.submit');
