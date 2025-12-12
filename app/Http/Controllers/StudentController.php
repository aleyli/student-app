<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.list', ['students' => $students]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:150',
            'course' => 'required|string|max:255',
            'year_level' => 'required|string|max:255',
        ]);

        Student::create($validated);
        return redirect('/students')->with('success', 'Student added successfully!');
    }
}
