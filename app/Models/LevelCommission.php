<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LevelCommission extends Model
{
    use HasFactory;

    protected $fillable = [
        'level',
        'level_name',
        'min_invest',
        'direct_referral',
        'commission',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'min_invest' => 'decimal:8',
            'direct_referral' => 'integer',
            'commission' => 'decimal:4',
            'is_active' => 'boolean',
        ];
    }
}