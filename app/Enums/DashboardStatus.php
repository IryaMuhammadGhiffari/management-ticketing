<?php

namespace App\Enums;

/**
 * Status ringkas untuk dashboard tim EGZY.
 *
 * Status lama tetap disimpan di tabel tiket. Enum ini hanya memetakan status
 * lama ke empat pilihan yang dipakai di dashboard.
 */
enum DashboardStatus: string
{
    case Baru = 'baru';
    case Dikerjakan = 'dikerjakan';
    case Menunggu = 'menunggu';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Baru => 'Baru',
            self::Dikerjakan => 'Dikerjakan',
            self::Menunggu => 'Menunggu',
            self::Selesai => 'Selesai',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Baru => '#38BDF8',
            self::Dikerjakan => '#2EF08A',
            self::Menunggu => '#FBBF24',
            self::Selesai => '#94A3B8',
        };
    }

    /**
     * Status lama yang termasuk dalam status ringkas ini.
     *
     * @return array<int, TicketStatus>
     */
    public function legacyStatuses(): array
    {
        return match ($this) {
            self::Baru => [TicketStatus::New, TicketStatus::Triaged],
            self::Dikerjakan => [TicketStatus::InProgress],
            self::Menunggu => [
                TicketStatus::AwaitingApproval,
                TicketStatus::WaitingThirdParty,
                TicketStatus::AwaitingConfirmation,
            ],
            self::Selesai => [TicketStatus::Closed],
        };
    }

    public static function fromTicketStatus(TicketStatus|string|null $status): ?self
    {
        if (is_string($status)) {
            $status = TicketStatus::tryFrom($status);
        }

        return match ($status) {
            TicketStatus::New, TicketStatus::Triaged => self::Baru,
            TicketStatus::InProgress => self::Dikerjakan,
            TicketStatus::AwaitingApproval,
            TicketStatus::WaitingThirdParty,
            TicketStatus::AwaitingConfirmation => self::Menunggu,
            TicketStatus::Closed => self::Selesai,
            TicketStatus::Cancelled, null => null,
        };
    }

    public function toTicketStatus(): TicketStatus
    {
        return match ($this) {
            self::Baru => TicketStatus::New,
            self::Dikerjakan => TicketStatus::InProgress,
            self::Menunggu => TicketStatus::WaitingThirdParty,
            self::Selesai => TicketStatus::Closed,
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status): array => [$status->value => $status->label()])
            ->all();
    }
}
