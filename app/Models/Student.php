<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Classroom;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

        public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }
    
    // Accessor to get grade from classroom name
    public function getGradeAttribute()
    {
        if (!$this->classroom) {
            return 'N/A';
        }
        
        // Extract grade from classroom name (e.g., "11 PPLG 1" -> "11")
        $name = $this->classroom->name;
        if (preg_match('/^(\d+)/', $name, $matches)) {
            return $matches[1];
        }
        
        return 'N/A';
    }
}
