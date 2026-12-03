<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Partner extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'regency',
        'pic_name',
        'pic_phone',
        'has_written_permission',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'has_written_permission' => 'boolean',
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

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * PKS Sumbar Pasal 4 ayat 2 huruf h: pekerjaan tidak boleh dialihkan tanpa izin tertulis.
     */
    public function canBeAssigned(): bool
    {
        return $this->is_active && $this->has_written_permission;
    }
}
