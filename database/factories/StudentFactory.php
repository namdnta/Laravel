<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Student;

class StudentFactory extends Factory
{

    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'grade' => $this->faker->randomElement(['11 IPA', '11 IPS', '12 IPA', '12 IPS']),
            'tanggal_lahir' => $this->faker->date(),
            'jenis_kelamin' => $this->faker->randomElement(['Laki-laki', 'Perempuan']),
            'alamat' => $this->faker->address(),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }

    
}
    

