<?php

namespace App\Models;

use App\Enums\Priority;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Contract extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'client_id',
        'pks_number',
        'starts_at',
        'ends_at',
        'status',
        'calculation_basis',
        'service_months',
        'media_communication',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
            'service_months' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function slaTargets(): HasMany
    {
        return $this->hasMany(ContractSlaTarget::class);
    }

    public function workHours(): HasMany
    {
        return $this->hasMany(ContractWorkHour::class);
    }

    public function holidays(): HasMany
    {
        return $this->hasMany(ContractHoliday::class);
    }

    public function isActiveOn(CarbonInterface $date): bool
    {
        return $this->starts_at->lte($date->copy()->startOfDay())
            && $this->ends_at->gte($date->copy()->startOfDay());
    }

    public function slaTargetFor(Priority $priority): ?ContractSlaTarget
    {
        return $this->slaTargets->firstWhere('priority', $priority);
    }

    /**
     * Kontrak tanpa parameter SLA atau jam kerja tidak boleh dipakai membuat tiket.
     */
    public function isReadyForTickets(): bool
    {
        if ($this->slaTargets()->count() === 0) {
            return false;
        }

        if ($this->calculation_basis === 'work_hours' && $this->workHours()->count() === 0) {
            return false;
        }

        return true;
    }

    public function isHoliday(CarbonInterface $date): bool
    {
        return $this->holidays()
            ->whereDate('date', $date->toDateString())
            ->exists();
    }

    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'ended');
    }
}
