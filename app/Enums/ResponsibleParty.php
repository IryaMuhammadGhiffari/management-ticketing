<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ResponsibleParty: string implements HasLabel
{
    case Egzy = 'egzy';
    case Bapenda = 'bapenda';
    case ThirdParty = 'pihak_ketiga';
    case ForceMajeure = 'force_majeure';

    public function getLabel(): string
    {
        return match ($this) {
            self::Egzy => 'EGZY',
            self::Bapenda => 'Bapenda',
            self::ThirdParty => 'Pihak ketiga',
            self::ForceMajeure => 'Force majeure',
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
