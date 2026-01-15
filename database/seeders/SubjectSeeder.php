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
            ['name' => 'MTK Dasar'],
            ['name' => 'MTK Lanjut'],
            ['name' => 'Mobile Dev Android'],
            ['name' => 'Mobile Dev Flutter'],
            ['name' => 'Web Dev Frontend'],
            ['name' => 'Web Dev Backend'],
            ['name' => 'Web Dev Fullstack'],
            ['name' => 'IPAS'],
            ['name' => 'PKN'],
            ['name' => 'PAI Putra'],
            ['name' => 'PAI Putri']
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }
    }
}
