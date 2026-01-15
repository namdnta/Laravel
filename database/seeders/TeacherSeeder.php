<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = Subject::all();
        
        $teachers = [
            // MTK teachers (2 teachers with different subjects)
            [
                'nama' => 'Dr. Ahmad Matematika',
                'subject_id' => $subjects->where('name', 'MTK Dasar')->first()?->id,
                'email' => 'ahmad.mtk@school.com',
                'phone_number' => '081234567801',
                'alamat' => 'Jl. Pendidikan No. 1, Jakarta'
            ],
            [
                'nama' => 'Siti Hitung, S.Pd',
                'subject_id' => $subjects->where('name', 'MTK Lanjut')->first()?->id,
                'email' => 'siti.mtk@school.com',
                'phone_number' => '081234567802',
                'alamat' => 'Jl. Guru No. 2, Jakarta'
            ],
            
            // Mobile Dev teachers (2 teachers with different specializations)
            [
                'nama' => 'Budi Android, S.Kom',
                'subject_id' => $subjects->where('name', 'Mobile Dev Android')->first()?->id,
                'email' => 'budi.mobile@school.com',
                'phone_number' => '081234567803',
                'alamat' => 'Jl. Teknologi No. 3, Jakarta'
            ],
            [
                'nama' => 'Rina Flutter, M.Kom',
                'subject_id' => $subjects->where('name', 'Mobile Dev Flutter')->first()?->id,
                'email' => 'rina.mobile@school.com',
                'phone_number' => '081234567804',
                'alamat' => 'Jl. Programming No. 4, Jakarta'
            ],
            
            // Web Dev teachers (3 teachers with different specializations)
            [
                'nama' => 'Dedi HTML, S.Kom',
                'subject_id' => $subjects->where('name', 'Web Dev Frontend')->first()?->id,
                'email' => 'dedi.web@school.com',
                'phone_number' => '081234567805',
                'alamat' => 'Jl. Frontend No. 5, Jakarta'
            ],
            [
                'nama' => 'Lisa Laravel, M.T',
                'subject_id' => $subjects->where('name', 'Web Dev Backend')->first()?->id,
                'email' => 'lisa.web@school.com',
                'phone_number' => '081234567806',
                'alamat' => 'Jl. Backend No. 6, Jakarta'
            ],
            [
                'nama' => 'Joko JavaScript, S.Pd',
                'subject_id' => $subjects->where('name', 'Web Dev Fullstack')->first()?->id,
                'email' => 'joko.web@school.com',
                'phone_number' => '081234567807',
                'alamat' => 'Jl. Fullstack No. 7, Jakarta'
            ],
            
            // IPAS teacher (1 teacher)
            [
                'nama' => 'Dr. Sarah Sains, M.Pd',
                'subject_id' => $subjects->where('name', 'IPAS')->first()?->id,
                'email' => 'sarah.ipas@school.com',
                'phone_number' => '081234567808',
                'alamat' => 'Jl. Sains No. 8, Jakarta'
            ],
            
            // PKN teacher (1 teacher)
            [
                'nama' => 'H. Bambang Pancasila, S.Sos',
                'subject_id' => $subjects->where('name', 'PKN')->first()?->id,
                'email' => 'bambang.pkn@school.com',
                'phone_number' => '081234567809',
                'alamat' => 'Jl. Pancasila No. 9, Jakarta'
            ],
            
            // PAI teachers (2 teachers with different specializations)
            [
                'nama' => 'Ustadz Rahman, S.Ag',
                'subject_id' => $subjects->where('name', 'PAI Putra')->first()?->id,
                'email' => 'rahman.pai@school.com',
                'phone_number' => '081234567810',
                'alamat' => 'Jl. Agama No. 10, Jakarta'
            ],
            [
                'nama' => 'Ustadzah Fatimah, M.Pd.I',
                'subject_id' => $subjects->where('name', 'PAI Putri')->first()?->id,
                'email' => 'fatimah.pai@school.com',
                'phone_number' => '081234567811',
                'alamat' => 'Jl. Islam No. 11, Jakarta'
            ]
        ];

        foreach ($teachers as $teacher) {
            Teacher::create($teacher);
        }
    }
}
