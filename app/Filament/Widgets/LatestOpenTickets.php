<?php

namespace App\Filament\Widgets;

use App\Enums\TicketStatus;
use App\Filament\Resources\Tickets\TicketResource;
use App\Models\Client;
use App\Models\Ticket;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * Daftar tiket terbuka terbaru di dashboard (RP-01).
 * Dapat difilter per klien dan status; angka mengikuti daftar tiket.
 */
class LatestOpenTickets extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Tiket terbuka terbaru')
            ->query(
                Ticket::query()
                    ->with(['unit.location.client', 'category'])
                    ->whereNotIn('status', [TicketStatus::Closed, TicketStatus::Cancelled])
            )
            ->columns([
                TextColumn::make('nomor_tiket')
                    ->label('Nomor tiket')
                    ->searchable(),
                TextColumn::make('unit.location.client.name')
                    ->label('Klien')
                    ->searchable(),
                TextColumn::make('unit.serial_number')
                    ->label('Unit')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->placeholder('-'),
                TextColumn::make('prioritas')
                    ->label('Prioritas')
                    ->badge(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
                TextColumn::make('waktu_laporan')
                    ->label('Dilaporkan')
                    ->since(),
            ])
            ->filters([
                SelectFilter::make('client_id')
                    ->label('Klien')
                    ->options(Client::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->query(function (Builder $query, array $data): Builder {
                        $clientId = $data['value'] ?? null;

                        if (blank($clientId)) {
                            return $query;
                        }

                        return $query->whereHas(
                            'unit.location',
                            fn (Builder $location): Builder => $location->where('client_id', $clientId)
                        );
                    }),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(
                        collect(TicketStatus::options())
                            ->except([TicketStatus::Closed->value, TicketStatus::Cancelled->value])
                            ->all()
                    ),
            ])
            ->defaultSort('waktu_laporan', 'desc')
            ->paginated(false)
            ->recordUrl(fn (Ticket $record): string => TicketResource::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('Tidak ada tiket terbuka')
            ->emptyStateDescription('Semua tiket sudah ditutup atau dibatalkan.');
    }
}
