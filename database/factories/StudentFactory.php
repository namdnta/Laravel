<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Classroom;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'classroom_id' => Classroom::factory(),
            'tanggal_lahir' => $this->faker->dateTimeBetween('-20 years', '-15 years')->format('Y-m-d'),
            'jenis_kelamin' => $this->faker->randomElement(['Laki-laki', 'Perempuan']),
            'alamat' => $this->faker->address(),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
