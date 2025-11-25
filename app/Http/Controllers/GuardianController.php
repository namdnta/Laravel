<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Student;
use Illuminate\Http\Request;

class GuardianController extends Controller
{
    public function index()
    {
        $guardians = Guardian::with('students')->get();
        return view('guardians', [
            'title' => 'Guardians',
            'guardians' => $guardians
        ]);
    }

    /**
     * Admin dashboard index for guardians
     */
    public function dashboardIndex()
    {
        $guardians = Guardian::withCount('students')->paginate(10);
        
        return view('admin.guardians.index', [
            'title' => 'Guardians Management',
            'guardians' => $guardians
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.guardians.create', [
            'title' => 'Add New Guardian'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'job' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:guardians,email'
        ]);

        $guardian = Guardian::create($validated);

        return redirect()->route('admin.guardians.index')->with('success', 'Guardian created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Guardian $guardian)
    {
        $guardian->load('students');
        
        return view('admin.guardians.show', [
            'title' => 'Guardian Details',
            'guardian' => $guardian
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guardian $guardian)
    {
        return view('admin.guardians.edit', [
            'title' => 'Edit Guardian',
            'guardian' => $guardian
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guardian $guardian)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'job' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:guardians,email,' . $guardian->id
        ]);

        $guardian->update($validated);

        return redirect()->route('admin.guardians.index')->with('success', 'Guardian updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guardian $guardian)
    {
        // Check if guardian has students assigned
        if ($guardian->students()->count() > 0) {
            return redirect()->route('admin.guardians.index')
                           ->with('error', 'Cannot delete guardian that has students assigned.');
        }

        $guardian->delete();
        
        return redirect()->route('admin.guardians.index')->with('success', 'Guardian deleted successfully!');
    }
}
