<?php

namespace App\Filament\Resources\Contracts\RelationManagers;

use App\Enums\Priority;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SlaTargetsRelationManager extends RelationManager
{
    protected static string $relationship = 'slaTargets';

    protected static ?string $title = 'Parameter SLA per prioritas';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('priority')
                    ->label('Prioritas')
                    ->options(Priority::class)
                    ->required(),
                TextInput::make('response_work_hours')
                    ->label('Target respons awal (jam kerja)')
                    ->helperText('Angka ini harus berasal dari PKS. Tidak ada nilai bawaan.')
                    ->required()
                    ->numeric()
                    ->minValue(0.01),
                TextInput::make('internal_resolution_work_hours')
                    ->label('Target penyelesaian internal (jam kerja, opsional)')
                    ->helperText('Tidak ditampilkan ke klien.')
                    ->numeric()
                    ->minValue(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('priority')
            ->columns([
                TextColumn::make('priority')
                    ->label('Prioritas')
                    ->badge(),
                TextColumn::make('response_work_hours')
                    ->label('Respons awal (jam)')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('internal_resolution_work_hours')
                    ->label('Penyelesaian internal (jam)')
                    ->numeric(decimalPlaces: 2)
                    ->placeholder('—')
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah parameter'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
