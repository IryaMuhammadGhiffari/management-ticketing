<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum SlaTreatment: string implements HasLabel
{
    case Running = 'running';
    case PauseWithEvidence = 'pause_with_evidence';
    case DirectorDecision = 'director_decision';
    case NotCounted = 'not_counted';

    public function getLabel(): string
    {
        return match ($this) {
            self::Running => 'SLA berjalan',
            self::PauseWithEvidence => 'Jeda dengan bukti',
            self::DirectorDecision => 'Dinilai Direktur',
            self::NotCounted => 'Tidak dihitung',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->getLabel()])
            ->all();
    }
}
