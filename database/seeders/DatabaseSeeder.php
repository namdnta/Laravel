<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student; 
use App\Models\Guardian;    
use App\Models\Classroom;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // First seed basic data
        $this->call([
            ClassroomSeeder::class,
            SubjectSeeder::class,
            GuardianSeeder::class,
            TeacherSeeder::class,
            StudentDummySeeder::class,
        ]);
    }
}
