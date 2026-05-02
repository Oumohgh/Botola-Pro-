<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FantasyScoringRule extends Model
{
    protected $fillable = [
        'sort_order',
        'action_key',
        'description_fr',
        'points_display',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }
}
