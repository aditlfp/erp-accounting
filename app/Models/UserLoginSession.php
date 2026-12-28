<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserLoginSession extends Model
{
    protected $fillable = [
        'uuid',
        'user_id',
        'session_id',
        'device_key',
        'login_at',
        'last_seen_at',
        'logout_at',
        'is_active',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'login_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'logout_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
