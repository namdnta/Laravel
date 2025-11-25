<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            ['name' => 'MTK'],
            ['name' => 'Mobile Dev'],
            ['name' => 'Web Dev'],
            ['name' => 'IPAS'],
            ['name' => 'PKN'],
            ['name' => 'PAI']
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }
    }
}
