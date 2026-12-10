<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemErrorLog extends Model
{
    protected $fillable = [
        'user_id',
        'module',
        'severity',
        'endpoint',
        'method',
        'ip_address',
        'message',
        'stack_trace',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
