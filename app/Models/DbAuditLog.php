<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DbAuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'table_name',
        'action_type',
        'record_id',
        'old_values',
        'new_values',
        'db_user',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
