<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ServiceStatus: string implements HasLabel
{
    case Include = 'include';
    case Subscription = 'subscription';
    case Ended = 'ended';

    public function getLabel(): string
    {
        return match ($this) {
            self::Include => 'Masa include',
            self::Subscription => 'Berlangganan',
            self::Ended => 'Berakhir',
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
