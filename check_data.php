<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== CLASSROOMS ===\n";
$classrooms = \App\Models\Classroom::orderBy('name')->get();
echo "Total: " . $classrooms->count() . "\n";
foreach ($classrooms as $classroom) {
    echo "- {$classroom->name}\n";
}

echo "\n=== SUBJECTS ===\n";
$subjects = \App\Models\Subject::orderBy('name')->get();
echo "Total: " . $subjects->count() . "\n";
foreach ($subjects as $subject) {
    echo "- {$subject->name}\n";
}

echo "\n=== TEACHERS BY SUBJECT ===\n";
$subjects = \App\Models\Subject::with('teachers')->orderBy('name')->get();
foreach ($subjects as $subject) {
    echo "• {$subject->name}: ";
    if ($subject->teachers->count() > 0) {
        $teacherNames = $subject->teachers->pluck('nama')->toArray();
        echo implode(', ', $teacherNames) . " ({$subject->teachers->count()} teachers)";
    } else {
        echo "No teachers assigned";
    }
    echo "\n";
}

echo "\n=== STUDENTS BY CLASSROOM ===\n";
$classrooms = \App\Models\Classroom::withCount('students')->orderBy('name')->get();
foreach ($classrooms as $classroom) {
    echo "• {$classroom->name}: {$classroom->students_count} students\n";
}

echo "\n=== SUMMARY ===\n";
echo "✅ Classrooms: " . \App\Models\Classroom::count() . " (Target: 5)\n";
echo "✅ Subjects: " . \App\Models\Subject::count() . " (Target: 6)\n";
echo "✅ Teachers: " . \App\Models\Teacher::count() . " (Target: 11)\n";
echo "✅ Students: " . \App\Models\Student::count() . "\n";
echo "✅ Guardians: " . \App\Models\Guardian::count() . "\n";