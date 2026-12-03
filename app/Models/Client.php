<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Client extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'regency',
        'province',
        'pic_name',
        'pic_phone',
        'whatsapp_group_name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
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

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class);
    }

    public function units(): HasManyThrough
    {
        return $this->hasManyThrough(Unit::class, Location::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    protected static function booted(): void
    {
        static::deleting(function (self $client): void {
            if ($client->units()->exists() || $client->contracts()->exists()) {
                throw new DomainException(
                    'Klien yang sudah punya kontrak atau unit tidak bisa dihapus. Nonaktifkan saja.'
                );
            }
        });
    }
}
