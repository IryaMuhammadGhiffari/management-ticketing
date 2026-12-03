<?php

namespace App\Models;

use App\Enums\ResponsibleParty;
use App\Enums\SlaTreatment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Category extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'subcategory',
        'responsible_party',
        'sla_treatment',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'responsible_party' => ResponsibleParty::class,
            'sla_treatment' => SlaTreatment::class,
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
}
