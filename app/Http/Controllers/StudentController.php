<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StudentController extends Controller
{
    /** Display a listing of the resource. */
    public function index()
    {
        $students = Student::orderBy('id', 'desc')->paginate(10);

        return Inertia::render('Students/Index', [
            'students' => $students,
        ]);
    }

    /** Show the form for creating a new resource. */
    public function create()
    {
        return Inertia::render('Students/Create');
    }

    /** Store a newly created resource in storage. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string|max:50',
            'course' => 'nullable|string|max:255',
        ]);

        Student::create($data);

        return redirect()->route('students.index');
    }

    /** Display the specified resource. */
    public function show(Student $student)
    {
        return Inertia::render('Students/Show', [
            'student' => $student,
        ]);
    }

    /** Show the form for editing the specified resource. */
    public function edit(Student $student)
    {
        return Inertia::render('Students/Edit', [
            'student' => $student,
        ]);
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:students,email,{$student->id}",
            'phone' => 'nullable|string|max:50',
            'course' => 'nullable|string|max:255',
        ]);

        $student->update($data);

        return redirect()->route('students.index');
    }

    /** Remove the specified resource from storage. */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index');
    }
}
