<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{

    use HasFactory;

    protected $fillable = [
        'matric_number',
        'full_name',
        'faculty',
        'department',
        'level',
        'campus',
        // 'is_eligible',
    ];
    
    public function candidate()
    {
        return $this->hasOne(Candidate::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
