<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    use HasFactory;

    protected $fillable = [
        'nama',
        'subject_id',
        'email',
        'phone_number',
        'alamat'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date' => 'date',
    ];

    // One-to-one relationship: each teacher belongs to only one subject
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
}
