<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('classroom')->get();

        return view('students.index', [
            'title' => 'Students',
            'students' => $students
        ]);
    }

    /**
     * Dashboard students listing with CRUD functionality
     */
    public function dashboardIndex()
    {
        $students = Student::with(['classroom', 'guardian'])->get();
        $classrooms = \App\Models\Classroom::all();
        $guardians = \App\Models\Guardian::all();

        return view('admin.students.dashboard', [
            'title' => 'Students Management',
            'students' => $students,
            'classrooms' => $classrooms,
            'guardians' => $guardians
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string',
            'email' => 'required|email',
            'classroom_id' => 'required|exists:classrooms,id',
            'guardian_id' => 'nullable|exists:guardians,id'
        ]);

        Student::create($validatedData);

        // Check if request is from dashboard
        if ($request->has('from_dashboard') || request()->routeIs('dashboard.students.store')) {
            return redirect()->route('dashboard.students.index')->with('success', 'Student created successfully!');
        }

        return redirect()->route('students.index')->with('success', 'Student created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'classroom_id' => 'required|exists:classrooms,id',
            'guardian_id' => 'nullable|exists:guardians,id'
        ]);

        $student->update($validatedData);

        return redirect()->back()->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->back()->with('success', 'Student deleted successfully!');
    }
}
