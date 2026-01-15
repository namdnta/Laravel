<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing one-to-one relationship:\n\n";

// Test from Teacher to Subject
$teacher = \App\Models\Teacher::first();
echo "Teacher: {$teacher->nama}\n";
echo "Subject: {$teacher->subject->name}\n\n";

// Test from Subject to Teacher
$subject = \App\Models\Subject::first();
echo "Subject: {$subject->name}\n";
echo "Teacher: " . ($subject->teacher ? $subject->teacher->nama : 'No teacher assigned') . "\n\n";

// Test trying to assign the same subject to another teacher (this should fail)
echo "Testing constraint - trying to create duplicate subject assignment:\n";
try {
    $existingSubjectId = \App\Models\Teacher::first()->subject_id;
    
    \App\Models\Teacher::create([
        'nama' => 'Test Teacher',
        'subject_id' => $existingSubjectId, // This should fail due to unique constraint
        'email' => 'test@example.com',
        'phone_number' => '123456789',
        'alamat' => 'Test Address'
    ]);
    
    echo "ERROR: Duplicate subject assignment was allowed - constraint not working!\n";
} catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
    echo "SUCCESS: Unique constraint is working - duplicate assignment prevented\n";
} catch (Exception $e) {
    echo "ERROR: Unexpected error: " . $e->getMessage() . "\n";
}