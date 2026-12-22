<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|max:100',
            'email'      => 'required|email|unique:students,email',
            'department' => 'required|max:100',
            'year'       => 'required|integer|between:1,4',
        ]);

        Student::create($data);
        return redirect()->route('students.index')->with('success', 'Student add successfully!');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name'       => 'required|max:100',
            'email'      => 'required|email|unique:students,email,' . $student->id,
            'department' => 'required|max:100',
            'year'       => 'required|integer|between:1,4',
        ]);

        $student->update($data);
        return redirect()->route('students.index')->with('success', 'Student update successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student delete successfully!');
    }
}