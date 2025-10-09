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
        // Remove subject_id from teachers table
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn('subject_id');
        });
        
        // Add teacher_id to subjects table
        Schema::table('subjects', function (Blueprint $table) {
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->foreign('teacher_id')->references('id')->on('teachers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove teacher_id from subjects table
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropForeign(['teacher_id']);
            $table->dropColumn('teacher_id');
        });
        
        // Add subject_id back to teachers table
        Schema::table('teachers', function (Blueprint $table) {
            $table->unsignedBigInteger('subject_id');
        });
    }
};
