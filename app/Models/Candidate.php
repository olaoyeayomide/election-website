<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'position',
        'manifesto',
        'photo',
        'level',
        'department',
        'faculty',
        'campus',
        'is_active',
    ];

    public function student() {
        return $this->belongTo(Student::class);
    }

    public function votes() {
        return $this->hasMany(Vote::class);
    }
}
