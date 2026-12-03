<?php

namespace App\Filament\Resources\Tickets\Tables;

use App\Enums\Priority;
use App\Enums\TicketStatus;
use App\Models\Client;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_tiket')
                    ->label('Nomor tiket')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('unit.location.client.name')
                    ->label('Klien')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('unit.serial_number')
                    ->label('Unit')
                    ->searchable(),
                TextColumn::make('unit.location.name')
                    ->label('Lokasi')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('pelapor_nama')
                    ->label('Pelapor')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('prioritas')
                    ->label('Prioritas')
                    ->badge()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('waktu_laporan')
                    ->label('Waktu laporan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(45)
                    ->tooltip(fn (?string $state): ?string => $state)
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('dihitung_sla')
                    ->label('Dihitung SLA')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('waktu_laporan', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(TicketStatus::options()),
                SelectFilter::make('prioritas')
                    ->label('Prioritas')
                    ->options(Priority::options()),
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
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
