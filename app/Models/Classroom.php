<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class Classroom extends Model
{
    /** @use HasFactory<\Database\Factories\ClassroomFactory> */
    use HasFactory;

    protected $fillable = [
        'classroom_name',
        'name',
        'grade_level',
        'capacity',
        'location',
        'description'
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'classroom_id');
    }
}
