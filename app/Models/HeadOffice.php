<?php

namespace App\Models;

use App\Models\Concerns\HasBusinessUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HeadOffice extends Model
{
    use HasBusinessUuid, HasFactory;

    protected $fillable = [
        'uuid',
        'code',
        'name',
        'address',
        'city',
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

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class, 'head_office_id', 'uuid');
    }
}
