<?php

namespace App\Models;

use App\Models\Concerns\HasBusinessUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    use HasBusinessUuid, HasFactory;

    protected $fillable = [
        'uuid',
        'head_office_id',
        'region_id',
        'code',
        'name',
        'address',
        'phone',
        'email',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function headOffice(): BelongsTo
    {
        return $this->belongsTo(HeadOffice::class, 'head_office_id', 'uuid');
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_id', 'uuid');
    }

    public function journals(): HasMany
    {
        return $this->hasMany(Journal::class, 'cabang_id', 'uuid');
    }

    public function salesInvoices(): HasMany
    {
        return $this->hasMany(SalesInvoice::class, 'cabang_id', 'uuid');
    }

    public function purchaseInvoices(): HasMany
    {
        return $this->hasMany(PurchaseInvoice::class, 'cabang_id', 'uuid');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'branch_id', 'uuid');
    }
}
