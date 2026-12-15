<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return view('index', ['list' => 'students', 'records' => Student::orderBy('id')->get()]);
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

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect('/students')->with('notice', 'Student deleted.');
    }
}
