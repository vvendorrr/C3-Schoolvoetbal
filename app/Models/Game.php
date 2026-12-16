<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'time',
        'field',
        'opponents',
        'pool',
    ];

    protected function casts(): array
    {
        return [
            'time' => 'datetime:H:i',
        ];
    }
}
