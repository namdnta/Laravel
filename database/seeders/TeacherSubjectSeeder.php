<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class TeacherSubjectSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar subject yang harus ada
        $subjects = ['PKN', 'IPA', 'IPS', 'Agama', 'MTK'];
        
        // Daftar nama guru
        $teacherNames = [
            'Bu Siti Nurhaliza',
            'Pak Ahmad Dahlan', 
            'Bu Ratna Sari',
            'Pak Budi Santoso',
            'Bu Dewi Lestari'
        ];
        
        // Clear existing data properly (handle foreign keys)
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Subject::truncate();
        Teacher::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        // Create teachers and subjects with one-to-one relationship
        foreach ($subjects as $index => $subjectName) {
            // Create teacher
            $teacher = Teacher::create([
                'nama' => $teacherNames[$index],
                'phone_number' => fake()->phoneNumber(),
                'email' => fake()->unique()->safeEmail(),
                'alamat' => fake()->address(),
            ]);
            
            // Create subject for this teacher
            Subject::create([
                'name' => $subjectName,
                'teacher_id' => $teacher->id,
            ]);
        }
        
        echo "Created " . count($subjects) . " teachers with their respective subjects\n";
    }
}