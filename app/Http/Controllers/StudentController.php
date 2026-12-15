<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function data(Request $request)
    {
        $pattern = '%'.$request->string('search')->trim()->toString().'%';
        $rows = Student::whereLike('name', $pattern)->orWhereLike('email', $pattern)->orWhereLike('phone', $pattern)->orderBy('id');
        $last = max(1, (int) ceil($rows->count() / 10));
        $page = min($last, max(1, $request->integer('page', 1)));

        return response()->json(['students' => $rows->forPage($page, 10)->get(), 'current_page' => $page, 'last_page' => $last]);
    }

    public function index()
    {
        return view('index', ['list' => 'students', 'records' => Student::orderBy('id')->paginate(10)]);
    }

    public function create()
    {
        $student = new Student;

        return view('record', ['list' => 'students', 'item' => $student, 'editing' => true]);
    }

    public function store(Request $request)
    {
        $student = new Student;
        $student->fill($request->validate($student->rules()));
        $student->save();

        return redirect('/students/'.$student->id)->with('notice', 'Student saved.');
    }

    public function show(Student $student)
    {
        return view('record', ['list' => 'students', 'item' => $student, 'editing' => false]);
    }

    public function edit(Student $student)
    {
        return view('record', ['list' => 'students', 'item' => $student, 'editing' => true]);
    }

    public function update(Request $request, Student $student)
    {
        $student->fill($request->validate($student->rules()));
        $student->save();

        return redirect('/students/'.$student->id)->with('notice', 'Student saved.');
    }

    public function delete(Student $student)
    {
        return view('partials.delete-confirmation', ['item' => $student, 'list' => 'students']);
    }

    public function destroy(Request $request, Student $student)
    {
        $student->delete();
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Student deleted successfully.']);
        }

        return redirect('/students')->with('notice', 'Student deleted.');
    }
}
