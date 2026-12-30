<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Investor extends Model
{
    protected $table = 'investors';

    protected $fillable = [
        'user_id',
        'package_name',
        'package_id',
        'return_type',
        'investment',
        'payable_amount',
        'duration',
        'total_receive',
        'total_receive_day',
        'total_due_day',
        'start_date',
        'next_cron',
        'last_cron',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'investment' => 'decimal:8',
            'payable_amount' => 'decimal:8',
            'duration' => 'integer',
            'total_receive' => 'integer',
            'total_receive_day' => 'integer',
            'total_due_day' => 'integer',
            'start_date' => 'datetime',
            'next_cron' => 'datetime',
            'last_cron' => 'datetime',
            'status' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class, 'package_id');
    }
}
