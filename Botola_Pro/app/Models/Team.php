<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Team extends Model
{
    protected $fillable = [
        'club_id',
        'name',
    ];

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }
}
