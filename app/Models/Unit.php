<?php

namespace App\Models;

use App\Enums\ServiceStatus;
use Carbon\CarbonImmutable;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Unit extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'serial_number',
        'type',
        'location_id',
        'bast_date',
        'service_end_date',
        'service_status',
        'service_status_override',
        'service_status_override_reason',
        'app_version',
        'mdm_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'bast_date' => 'date',
            'service_end_date' => 'date',
            'service_status' => ServiceStatus::class,
            'service_status_override' => ServiceStatus::class,
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function locationHistories(): HasMany
    {
        return $this->hasMany(UnitLocationHistory::class);
    }

    public function isWithinServicePeriod(?CarbonImmutable $at = null): bool
    {
        $at ??= CarbonImmutable::now();

        return $at->startOfDay()->lte($this->service_end_date);
    }

    public function effectiveServiceStatus(?CarbonImmutable $at = null): ServiceStatus
    {
        if ($this->service_status_override !== null) {
            return $this->service_status_override;
        }

        return $this->calculateServiceStatus($at);
    }

    private function calculateServiceStatus(?CarbonImmutable $at = null): ServiceStatus
    {
        $at ??= CarbonImmutable::now();

        if (! $this->isWithinServicePeriod($at)) {
            return ServiceStatus::Ended;
        }

        $hasSubscription = $this->location?->client?->contracts()
            ->where('status', 'subscription')
            ->whereDate('starts_at', '<=', $at->toDateString())
            ->whereDate('ends_at', '>=', $at->toDateString())
            ->exists() ?? false;

        return $hasSubscription ? ServiceStatus::Subscription : ServiceStatus::Include;
    }

    /**
     * Memindahkan unit ke lokasi lain sambil menyimpan riwayat lokasi lama
     * (US-MD-04). Lokasi hanya berubah lewat metode ini.
     */
    public function moveTo(Location $location, ?User $changedBy = null, ?string $reason = null): void
    {
        if ($this->location_id === $location->id) {
            return;
        }

        DB::transaction(function () use ($location, $changedBy, $reason): void {
            $fromLocationId = $this->location_id;

            $this->location_id = $location->id;
            $this->save();

            UnitLocationHistory::create([
                'unit_id' => $this->id,
                'from_location_id' => $fromLocationId,
                'to_location_id' => $location->id,
                'moved_at' => now(),
                'changed_by' => $changedBy?->id,
                'reason' => $reason,
            ]);
        });
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('serial_number', 'like', "%{$term}%")
                ->orWhereHas('location', fn (Builder $l) => $l->where('name', 'like', "%{$term}%"));
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    protected static function booted(): void
    {
        static::saving(function (self $unit): void {
            if ($unit->service_end_date === null && $unit->bast_date !== null) {
                $unit->service_end_date = $unit->bast_date->copy()->addMonths(12);
            }

            $unit->service_status = $unit->effectiveServiceStatus();
        });

        static::deleting(function (self $unit): void {
            if ($unit->locationHistories()->exists()) {
                throw new DomainException(
                    'Unit yang punya riwayat perpindahan tidak bisa dihapus. Nonaktifkan saja.'
                );
            }
        });
    }
}
