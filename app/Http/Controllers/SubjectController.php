<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subjects = Subject::with('teacher')->get();
        return view(
            'subjects.index',
            [
                'title' => 'Subjects',
                'subjects' => $subjects
            ]);
    }

    /**
     * Admin dashboard index for subjects
     */
    public function dashboardIndex()
    {
        $subjects = Subject::withCount('teachers')->paginate(10);
        
        return view('admin.subjects.index', [
            'title' => 'Subjects Management',
            'subjects' => $subjects
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.subjects.create', [
            'title' => 'Add New Subject'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:subjects,name'
        ]);

        Subject::create($validatedData);

        return redirect()->route('admin.subjects.index')->with('success', 'Subject created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        $subject->load('teachers');
        
        return view('admin.subjects.show', [
            'title' => 'Subject Details',
            'subject' => $subject
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        return view('admin.subjects.edit', [
            'title' => 'Edit Subject',
            'subject' => $subject
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:subjects,name,' . $subject->id
        ]);

        $subject->update($validatedData);

        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     * Note: This should be restricted as subjects have relationships with teachers
     */
    public function destroy(Subject $subject)
    {
        // Check if subject has teachers assigned
        if ($subject->teachers()->count() > 0) {
            return redirect()->route('admin.subjects.index')
                           ->with('error', 'Cannot delete subject that has teachers assigned to it.');
        }

        $subject->delete();
        
        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted successfully!');
    }
}
