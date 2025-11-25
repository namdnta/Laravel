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
        // Remove teacher_id from subjects table if it exists
        Schema::table('subjects', function (Blueprint $table) {
            if (Schema::hasColumn('subjects', 'teacher_id')) {
                $table->dropForeign(['teacher_id']);
                $table->dropColumn('teacher_id');
            }
        });
        
        // Add subject_id back to teachers table for the required relationship
        // Each teacher teaches one subject, but each subject can have multiple teachers
        Schema::table('teachers', function (Blueprint $table) {
            if (!Schema::hasColumn('teachers', 'subject_id')) {
                $table->unsignedBigInteger('subject_id')->nullable();
                $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('set null');
            }
        });

        // Drop the teacher_subject pivot table if it exists since we're using direct relationship
        Schema::dropIfExists('teacher_subject');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove subject_id from teachers table
        Schema::table('teachers', function (Blueprint $table) {
            if (Schema::hasColumn('teachers', 'subject_id')) {
                $table->dropForeign(['subject_id']);
                $table->dropColumn('subject_id');
            }
        });
        
        // Add teacher_id back to subjects table
        Schema::table('subjects', function (Blueprint $table) {
            if (!Schema::hasColumn('subjects', 'teacher_id')) {
                $table->unsignedBigInteger('teacher_id')->nullable();
                $table->foreign('teacher_id')->references('id')->on('teachers');
            }
        });

        // Recreate teacher_subject pivot table
        Schema::create('teacher_subject', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['teacher_id', 'subject_id']);
        });
    }
};
