<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanionTimeLog extends Model
{
    protected $table = 'companion_time_logs';

    protected $fillable = [
        'ao_file_link_id',
        'item_code',
        'user_id',
        'action',
        'action_taken',
        'recorded_at',
        'status',
        'rfa_reference',
        'artwork_id'
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(AoModel::class, 'ao_file_link_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}