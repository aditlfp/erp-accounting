<?php

namespace App\Models;

use App\Models\Concerns\HasBusinessUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChartAccount extends Model
{
    use HasBusinessUuid, HasFactory;

    protected $fillable = [
        'uuid',
        'kd_account',
        'nm_account',
        'type_account_id',
        'currency',
        'saldo_normal',
        'level',
        'keterangan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function typeAccount(): BelongsTo
    {
        return $this->belongsTo(TypeAccount::class, 'type_account_id', 'uuid');
    }

    public function journalDetails(): HasMany
    {
        return $this->hasMany(JournalDetail::class, 'chart_account_id', 'uuid');
    }
}
