<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::query()->orderBy('created_at', 'desc')->get();

        return view('student', compact('students'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|unique:students,email',
            'age' => 'integer|min:1|max:120',
        ]);

        Student::create($validatedData);

        return redirect()->route('students.index')->with('status', 'Student saved successfully.');
    }
}
