<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name'
    ];

    // One-to-one relationship: each subject has only one teacher
    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'subject_id');
    }
}
