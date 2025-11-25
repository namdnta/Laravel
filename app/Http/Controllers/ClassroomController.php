<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::all();
        return view('classrooms.index', [
            'title' => 'Classrooms',
            'classrooms' => $classrooms
        ]);
    }

    /**
     * Admin dashboard index for classrooms
     */
    public function dashboardIndex()
    {
        $classrooms = Classroom::withCount('students')->paginate(10);
        
        return view('admin.classrooms.index', [
            'title' => 'Classrooms Management',
            'classrooms' => $classrooms
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.classrooms.create', [
            'title' => 'Add New Classroom'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'classroom_name' => 'required|string|max:255|unique:classrooms,classroom_name',
            'grade_level' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'location' => 'nullable|string',
            'description' => 'nullable|string'
        ]);

        Classroom::create($validatedData);

        return redirect()->route('admin.classrooms.index')->with('success', 'Classroom created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Classroom $classroom)
    {
        $classroom->load(['students']);
        
        return view('admin.classrooms.show', [
            'title' => 'Classroom Details',
            'classroom' => $classroom
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classroom $classroom)
    {
        return view('admin.classrooms.edit', [
            'title' => 'Edit Classroom',
            'classroom' => $classroom
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classroom $classroom)
    {
        $validatedData = $request->validate([
            'classroom_name' => 'required|string|max:255|unique:classrooms,classroom_name,' . $classroom->id,
            'grade_level' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'location' => 'nullable|string',
            'description' => 'nullable|string'
        ]);

        $classroom->update($validatedData);

        return redirect()->route('admin.classrooms.index')->with('success', 'Classroom updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     * Note: This should be restricted as classrooms have relationships
     */
    public function destroy(Classroom $classroom)
    {
        // Check if classroom has students
        if ($classroom->students()->count() > 0) {
            return redirect()->route('admin.classrooms.index')
                           ->with('error', 'Cannot delete classroom that has students assigned to it.');
        }

        $classroom->delete();
        
        return redirect()->route('admin.classrooms.index')->with('success', 'Classroom deleted successfully!');
    }
}
