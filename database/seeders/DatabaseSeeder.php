<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student; // ✅ tambahin ini
use App\Models\Guardian;    
use App\Models\Classroom;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed teachers and subjects first (1:1 relationship)
        $this->call(TeacherSubjectSeeder::class);
        
        // Then seed other data
        Guardian::factory()->count(10)->create();
        Classroom::factory(4)->
        hasStudents(10)
        ->create();
    }
}
