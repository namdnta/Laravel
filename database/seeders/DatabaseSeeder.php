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
        //Student::factory(30)->create();
        Guardian::factory()->count(10)->create();
        Classroom::factory(4)->
        hasStudents(10)
        ->create();
    }
}
