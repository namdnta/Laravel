<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guardian extends Model
{
    /** @use HasFactory<\Database\Factories\GuardianFactory> */
    use HasFactory;

    protected $table = 'guardians';

    protected $fillable = [
        'name', 
        'job', 
        'phone', 
        'email',
        'address',
        'relationship',
        'emergency_contact'
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'guardian_id');
    }
}
