<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return StudentResource::collection(Student::orderBy('id')->get());
    }

    public function show(Student $student)
    {
        return new StudentResource($student);
    }

    public function store(Request $request)
    {
        $student = new Student;
        $student->fill($request->validate($student->rules()))->save();

        return (new StudentResource($student->refresh()))->response()->setStatusCode(201);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($student->rules()));

        return new StudentResource($student->refresh());
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return response()->noContent();
    }
}
