<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $fillable = [
        'name',
        'election_id',
    ];

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }
}
