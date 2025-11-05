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

    public function teachers()
    {
        return $this->hasMany(Teacher::class, 'subject_id');
    }

    // Get the first teacher for this subject
    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'subject_id');
    }
}
