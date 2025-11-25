<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Guardian;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard with statistics
     */
    public function index()
    {
        $stats = [
            'total_students' => Student::count(),
            'total_teachers' => Teacher::count(),
            'total_classrooms' => Classroom::count(),
            'total_subjects' => Subject::count(),
            'total_guardians' => Guardian::count(),
            'recent_students' => Student::with('classroom')->latest()->take(5)->get(),
            'recent_teachers' => Teacher::latest()->take(5)->get(),
        ];

        return view('admin.dashboard', [
            'title' => 'Admin Dashboard',
            'stats' => $stats
        ]);
    }
}
