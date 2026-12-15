<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return CourseResource::collection(Course::orderBy('id')->get());
    }

    public function show(Course $course)
    {
        return new CourseResource($course);
    }

    public function store(Request $request)
    {
        $course = new Course;
        $course->fill($request->validate($course->rules()))->save();

        return (new CourseResource($course->refresh()))->response()->setStatusCode(201);
    }

    public function update(Request $request, Course $course)
    {
        $course->update($request->validate($course->rules()));

        return new CourseResource($course->refresh());
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return response()->noContent();
    }
}
