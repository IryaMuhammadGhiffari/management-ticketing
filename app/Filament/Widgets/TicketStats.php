<?php

namespace App\Filament\Widgets;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Ringkasan tiket untuk dashboard (RP-01).
 *
 * Angka dihitung dari tabel tiket yang sama dengan daftar tiket, sehingga
 * dashboard dan daftar tiket tidak bisa berbeda.
 */
class TicketStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Ringkasan tiket';

    protected ?string $description = 'Kondisi tiket saat ini di seluruh klien pilot.';

    protected function getStats(): array
    {
        $openStatuses = [
            TicketStatus::New,
            TicketStatus::Triaged,
            TicketStatus::AwaitingApproval,
            TicketStatus::InProgress,
            TicketStatus::WaitingThirdParty,
            TicketStatus::AwaitingConfirmation,
        ];

        $open = Ticket::query()->whereIn('status', $openStatuses)->count();
        $new = Ticket::query()->where('status', TicketStatus::New)->count();
        $inProgress = Ticket::query()->where('status', TicketStatus::InProgress)->count();
        $waitingThirdParty = Ticket::query()->where('status', TicketStatus::WaitingThirdParty)->count();
        $awaitingConfirmation = Ticket::query()->where('status', TicketStatus::AwaitingConfirmation)->count();
        $closedThisMonth = Ticket::query()
            ->where('status', TicketStatus::Closed)
            ->where('waktu_ditutup', '>=', now()->startOfMonth())
            ->count();

        return [
            Stat::make('Tiket terbuka', $open)
                ->description('Belum ditutup atau dibatalkan')
                ->descriptionIcon(Heroicon::OutlinedTicket)
                ->color('primary'),
            Stat::make('Baru', $new)
                ->description('Belum ditriase')
                ->descriptionIcon(Heroicon::OutlinedInbox)
                ->color('info'),
            Stat::make('Dikerjakan', $inProgress)
                ->description('Sedang ditangani helpdesk')
                ->descriptionIcon(Heroicon::OutlinedWrench)
                ->color('warning'),
            Stat::make('Menunggu pihak ketiga', $waitingThirdParty)
                ->description('SLA dijeda sementara')
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->color('gray'),
            Stat::make('Menunggu konfirmasi', $awaitingConfirmation)
                ->description('Selesai, menunggu PIC klien')
                ->descriptionIcon(Heroicon::OutlinedCheckCircle)
                ->color('success'),
            Stat::make('Ditutup bulan ini', $closedThisMonth)
                ->description('Sudah dikonfirmasi PIC')
                ->descriptionIcon(Heroicon::OutlinedCheckCircle)
                ->color('success'),
        ];
    }
}
