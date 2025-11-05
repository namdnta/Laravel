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

        $this->call(TeacherSubjectSeeder::class);
        
        // Then seed other data
        Guardian::factory()->count(10)->create();
        Classroom::factory(4)->
        hasStudents(10)
        ->create();
    }
}
