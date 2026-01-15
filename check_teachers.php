<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Current teachers and their subjects:\n";
foreach(\App\Models\Teacher::with('subject')->get() as $teacher) {
    $subjectName = $teacher->subject ? $teacher->subject->name : 'No subject';
    echo "{$teacher->nama} - Subject ID: {$teacher->subject_id} ({$subjectName})\n";
}

echo "\nSubject usage count:\n";
$subjectCounts = \App\Models\Teacher::select('subject_id', \DB::raw('count(*) as count'))
    ->groupBy('subject_id')
    ->get();

foreach($subjectCounts as $count) {
    $subject = \App\Models\Subject::find($count->subject_id);
    $subjectName = $subject ? $subject->name : 'Unknown subject';
    echo "Subject ID {$count->subject_id} ({$subjectName}): {$count->count} teachers\n";
}