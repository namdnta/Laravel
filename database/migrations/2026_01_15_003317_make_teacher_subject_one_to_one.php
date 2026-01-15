<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, clean up existing data to avoid constraint violations
        // Find duplicate subject assignments and update them
        $duplicateSubjects = \DB::table('teachers')
            ->select('subject_id', \DB::raw('count(*) as count'))
            ->groupBy('subject_id')
            ->having('count', '>', 1)
            ->get();

        // For each subject with multiple teachers, we need to create new subjects or reassign
        foreach ($duplicateSubjects as $duplicate) {
            $teachersWithThisSubject = \DB::table('teachers')
                ->where('subject_id', $duplicate->subject_id)
                ->get();
                
            $subject = \DB::table('subjects')->find($duplicate->subject_id);
            $subjectBaseName = $subject->name;
            
            // Keep the first teacher with original subject, create new subjects for others
            $teachersToUpdate = $teachersWithThisSubject->slice(1);
            $counter = 1;
            
            foreach ($teachersToUpdate as $teacher) {
                // Create a new subject variant
                $newSubjectName = $subjectBaseName . ' - Level ' . ($counter + 1);
                $newSubjectId = \DB::table('subjects')->insertGetId([
                    'name' => $newSubjectName,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                // Update teacher to use new subject
                \DB::table('teachers')
                    ->where('id', $teacher->id)
                    ->update(['subject_id' => $newSubjectId]);
                    
                $counter++;
            }
        }

        // Now add unique constraint to subject_id in teachers table
        Schema::table('teachers', function (Blueprint $table) {
            // First, drop the existing foreign key if it exists
            if (Schema::hasColumn('teachers', 'subject_id')) {
                $table->dropForeign(['subject_id']);
            }
            
            // Add unique constraint to subject_id
            $table->unique('subject_id');
            
            // Re-add the foreign key constraint
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            // Drop the foreign key and unique constraint
            $table->dropForeign(['subject_id']);
            $table->dropUnique(['subject_id']);
            
            // Re-add the foreign key without unique constraint
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('set null');
        });
    }
};
