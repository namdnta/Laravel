<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Classroom;

class ClassroomSeeder extends Seeder
{
    public function run(): void
    {
        $classrooms = [
            ['name' => '11 PPLG 1'],
            ['name' => '11 PPLG 2'],
            ['name' => '10 PPLG 1'],
            ['name' => '10 PPLG 2'],
            ['name' => '10 PPLG 3']
        ];

        foreach ($classrooms as $classroom) {
            Classroom::create($classroom);
        }
    }
}

