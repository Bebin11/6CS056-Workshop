<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function search(Request $request)
    {
        $term = $request->string('search')->trim()->toString();

        return response()->json(Course::visibleTo($request->user())->whereLike('name', '%'.$term.'%')->orderBy('id')->get());
    }

    public function index()
    {
        return view('index', ['list' => 'courses', 'records' => Course::visibleTo(auth()->user())->orderBy('id')->get()]);
    }

    public function create()
    {
        $course = new Course;

        return view('record', ['list' => 'courses', 'item' => $course, 'editing' => true]);
    }

    public function store(Request $request)
    {
        $course = new Course;
        $course->fill($request->validate($course->rules()));
        $request->user()->courses()->save($course);

        return redirect('/courses/'.$course->id)->with('notice', 'Course saved.');
    }

    public function show(Course $course)
    {
        return view('record', ['list' => 'courses', 'item' => $course, 'editing' => false]);
    }

    public function edit(Course $course)
    {
        return view('record', ['list' => 'courses', 'item' => $course, 'editing' => true]);
    }

    public function update(Request $request, Course $course)
    {
        $course->fill($request->validate($course->rules()));
        $course->save();

        return redirect('/courses/'.$course->id)->with('notice', 'Course saved.');
    }

    public function delete(Course $course)
    {
        return view('partials.delete-confirmation', ['item' => $course, 'list' => 'courses']);
    }

    public function destroy(Request $request, Course $course)
    {
        $course->delete();
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Course deleted successfully.']);
        }

        return redirect('/courses')->with('notice', 'Course deleted.');
    }
}
