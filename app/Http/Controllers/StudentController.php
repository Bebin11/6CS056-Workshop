<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function showForm()
    {
        return view('student-form');
    }

    public function submitForm(Request $request)
    {
        $student = $request->validate(['name' => 'required|string|max:255', 'age' => 'required|integer|min:0', 'email' => 'required|email|max:255']);

        return view('student-form', compact('student'));
    }
}
