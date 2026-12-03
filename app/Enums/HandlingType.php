<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum HandlingType: string implements HasLabel
{
    case RemoteMdm = 'remote_mdm';
    case PartnerVisit = 'kunjungan_mitra';

    public function getLabel(): string
    {
        return match ($this) {
            self::RemoteMdm => 'Remote (MDM)',
            self::PartnerVisit => 'Kunjungan mitra',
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
