<?php

namespace Database\Factories;

use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['PKN', 'IPA', 'IPS', 'Agama', 'MTK']),
            'teacher_id' => Teacher::factory(),
        ];
    }
}
