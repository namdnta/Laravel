<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Classroom;
use App\Models\Guardian;
use Illuminate\Database\Seeder;

class StudentDummySeeder extends Seeder
{
    public function run(): void
    {
        // Data nama siswa Indonesia yang realistis
        $studentNames = [
            'Ahmad Rizki Pratama',
            'Siti Nurhaliza',
            'Budi Santoso',
            'Dewi Lestari',
            'Andi Wijaya',
            'Putri Rahayu',
            'Dimas Prasetyo',
            'Rina Sari',
            'Fajar Ramadhan',
            'Maya Sari',
            'Eko Prabowo',
            'Indira Kusuma',
            'Reza Aditya',
            'Nabila Fitri',
            'Arif Budiman',
            'Sari Wulandari',
            'Yoga Pratama',
            'Lestari Dwi',
            'Hendra Gunawan',
            'Fitria Anggraini'
        ];

        $addresses = [
            'Jl. Merdeka No. 12, Jakarta Pusat',
            'Jl. Sudirman No. 45, Bandung',
            'Jl. Diponegoro No. 78, Yogyakarta',
            'Jl. Gatot Subroto No. 23, Surabaya',
            'Jl. Ahmad Yani No. 56, Semarang',
            'Jl. Pahlawan No. 34, Medan',
            'Jl. Kartini No. 67, Solo',
            'Jl. Imam Bonjol No. 89, Malang',
            'Jl. Cut Nyak Dien No. 21, Denpasar',
            'Jl. Veteran No. 43, Makassar'
        ];

        // Ambil ID classroom dan guardian yang tersedia
        $classroomIds = Classroom::pluck('id')->toArray();
        $guardianIds = Guardian::pluck('id')->toArray();

        // Buat 20 student dummy
        for ($i = 0; $i < 20; $i++) {
            Student::create([
                'nama' => $studentNames[$i],
                'email' => strtolower(str_replace(' ', '.', $studentNames[$i])) . '@student.example.com',
                'tanggal_lahir' => fake('id_ID')->dateTimeBetween('2005-01-01', '2008-12-31')->format('Y-m-d'),
                'jenis_kelamin' => fake()->randomElement(['Laki-laki', 'Perempuan']),
                'alamat' => $addresses[$i % count($addresses)],
                'classroom_id' => fake()->randomElement($classroomIds),
                'guardian_id' => fake()->randomElement($guardianIds),
            ]);
        }

        echo "Created 20 student dummy data successfully!\n";
    }
}