<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'position',
        'points',
        'wins',
        'draws',
        'losses',
        'gf',
        'ga',
    ];

    public function team()
    {
        return $this->hasOne(Team::class);
    }
}
