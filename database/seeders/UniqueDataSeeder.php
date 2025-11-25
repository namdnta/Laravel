<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Guardian;
use Illuminate\Database\Seeder;

class UniqueDataSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        Classroom::query()->delete();
        Guardian::query()->delete();
        
        // Create unique classrooms
        $classroomNames = [
            '10 PPLG 1',
            '10 PPLG 2', 
            '11 PPLG 1',
            '11 PPLG 2',
            '12 PPLG 1',
            '12 PPLG 2',
            '10 TKJ 1',
            '11 TKJ 1',
            '12 TKJ 1'
        ];
        
        foreach ($classroomNames as $name) {
            Classroom::create(['name' => $name]);
        }
        
        // Create unique guardians
        $guardianNames = [
            'Ahmad Santoso',
            'Siti Nurhaliza', 
            'Budi Prakoso',
            'Ratna Sari',
            'Joko Widodo',
            'Mega Wati',
            'Andi Susanto',
            'Dewi Lestari',
            'Rudi Hartono',
            'Sri Mulyani'
        ];
        
        foreach ($guardianNames as $name) {
            Guardian::create([
                'name' => $name,
                'job' => fake()->jobTitle(),
                'phone' => fake()->phoneNumber(),
                'email' => fake()->unique()->safeEmail()
            ]);
        }
        
        echo "Created " . count($classroomNames) . " unique classrooms\n";
        echo "Created " . count($guardianNames) . " unique guardians\n";
    }
}