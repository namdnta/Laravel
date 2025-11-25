<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::with('subject')->get();

        return view('teachers.index', [
            'title' => 'Teachers',
            'teachers' => $teachers
        ]);
    }

    /**
     * Admin dashboard index for teachers
     */
    public function dashboardIndex()
    {
        $teachers = Teacher::with('subject')->paginate(10);
        
        return view('admin.teachers.index', [
            'title' => 'Teachers Management',
            'teachers' => $teachers
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subjects = Subject::all();
        
        return view('admin.teachers.create', [
            'title' => 'Add New Teacher',
            'subjects' => $subjects
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'email' => 'required|email|unique:teachers,email',
            'phone_number' => 'required|string',
            'alamat' => 'nullable|string'
        ]);

        Teacher::create($validatedData);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        $teacher->load('subject');
        
        return view('admin.teachers.show', [
            'title' => 'Teacher Details',
            'teacher' => $teacher
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        $subjects = Subject::all();
        
        return view('admin.teachers.edit', [
            'title' => 'Edit Teacher',
            'teacher' => $teacher,
            'subjects' => $subjects
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone_number' => 'required|string',
            'alamat' => 'nullable|string'
        ]);

        $teacher->update($validatedData);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        
        return redirect()->route('admin.teachers.index')->with('success', 'Teacher deleted successfully!');
    }
}
