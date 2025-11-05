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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::all();
        return view('admin.guardians.create', compact('students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'guardian_name' => 'required|string|max:255',
            'relationship' => 'required|string|in:father,mother,grandfather,grandmother,uncle,aunt,guardian,other',
            'phone_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'occupation' => 'nullable|string|max:255',
            'income_level' => 'nullable|in:low,middle,high',
            'address' => 'required|string',
            'students' => 'nullable|array',
            'students.*' => 'exists:students,id',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
        ]);

        $guardian = Guardian::create($validated);

        // Attach selected students
        if ($request->has('students')) {
            $guardian->students()->attach($request->students);
        }

        return redirect()->route('guardians.index')->with('success', 'Guardian created successfully!');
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
