<?php

namespace App\Models;

use App\Enums\Priority;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContractSlaTarget extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id',
        'priority',
        'response_work_hours',
        'internal_resolution_work_hours',
    ];

    protected function casts(): array
    {
        return [
            'priority' => Priority::class,
            'response_work_hours' => 'decimal:2',
            'internal_resolution_work_hours' => 'decimal:2',
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }
}
