<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Position extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'election_id',
    ];

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }
}
