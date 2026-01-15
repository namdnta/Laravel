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
        $students = Student::with(['classroom', 'guardian'])->paginate(8);
        $classrooms = \App\Models\Classroom::all();
        $guardians = \App\Models\Guardian::all();

        return view('admin.students.index', [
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
        $classrooms = \App\Models\Classroom::all();
        $guardians = \App\Models\Guardian::all();
        
        return view('admin.students.create', [
            'title' => 'Add New Student',
            'classrooms' => $classrooms,
            'guardians' => $guardians
        ]);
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

        // Always redirect back to dashboard students page with success message
        return redirect()->route('dashboard.students.index')->with('success', 'Student created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::with(['classroom', 'guardian'])->findOrFail($id);
        
        // If request is AJAX, return partial view for modal
        if (request()->ajax()) {
            return response()->json([
                'student' => $student,
                'html' => view('admin.students.show-content', compact('student'))->render()
            ]);
        }
        
        return view('admin.students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $student = Student::with(['classroom', 'guardian'])->findOrFail($id);
        $classrooms = \App\Models\Classroom::all();
        $guardians = \App\Models\Guardian::all();
        
        // If request is AJAX, return JSON for modal
        if (request()->ajax()) {
            return response()->json([
                'student' => $student,
                'classrooms' => $classrooms,
                'guardians' => $guardians
            ]);
        }
        
        return view('admin.students.edit', [
            'title' => 'Edit Student',
            'student' => $student,
            'classrooms' => $classrooms,
            'guardians' => $guardians
        ]);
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

        return redirect()->route('dashboard.students.index')->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('dashboard.students.index')->with('success', 'Student deleted successfully!');
    }
}
