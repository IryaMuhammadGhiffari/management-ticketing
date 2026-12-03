<?php

namespace App\Filament\Resources\Tickets\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'activities';

    protected static ?bool $isLazyLoaded = false;

    protected static ?string $title = 'Riwayat perubahan (audit log)';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'director']) ?? false;
    }

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('event')
                    ->label('Peristiwa')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'created' => 'info',
                        'status_changed' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'created' => 'Dibuat',
                        'updated' => 'Diubah',
                        'status_changed' => 'Perubahan status',
                        'deleted' => 'Dihapus',
                        default => (string) $state,
                    }),
                TextColumn::make('causer.name')
                    ->label('Oleh')
                    ->placeholder('Sistem'),
                TextColumn::make('description')
                    ->label('Keterangan')
                    ->wrap(),
                TextColumn::make('perubahan')
                    ->label('Sebelum → sesudah')
                    ->limit(120)
                    ->tooltip(fn (?string $state): ?string => $state)
                    ->wrap()
                    ->placeholder('-'),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50]);
    }
}
