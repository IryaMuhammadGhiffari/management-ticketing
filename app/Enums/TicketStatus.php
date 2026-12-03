<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TicketStatus: string implements HasColor, HasLabel
{
    case New = 'baru';
    case Triaged = 'triase';
    case AwaitingApproval = 'menunggu_persetujuan';
    case InProgress = 'dikerjakan';
    case WaitingThirdParty = 'menunggu_pihak_ketiga';
    case AwaitingConfirmation = 'selesai_menunggu_konfirmasi';
    case Closed = 'ditutup';
    case Cancelled = 'dibatalkan';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => 'Baru',
            self::Triaged => 'Triase',
            self::AwaitingApproval => 'Menunggu persetujuan',
            self::InProgress => 'Dikerjakan',
            self::WaitingThirdParty => 'Menunggu pihak ketiga',
            self::AwaitingConfirmation => 'Selesai – menunggu konfirmasi',
            self::Closed => 'Ditutup',
            self::Cancelled => 'Dibatalkan',
        };
    }

    /**
     * Hanya dua status ini yang menghentikan hitungan SLA.
     */
    public function pausesSla(): bool
    {
        return in_array($this, [self::WaitingThirdParty, self::AwaitingConfirmation], true);
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Closed, self::Cancelled], true);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'info',
            self::Triaged => 'warning',
            self::AwaitingApproval => 'warning',
            self::InProgress => 'primary',
            self::WaitingThirdParty => 'gray',
            self::AwaitingConfirmation => 'success',
            self::Closed => 'success',
            self::Cancelled => 'danger',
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
