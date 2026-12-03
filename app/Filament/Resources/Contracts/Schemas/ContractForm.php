<?php

namespace App\Filament\Resources\Contracts\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContractForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('client_id')
                    ->label('Klien')
                    ->relationship('client', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('pks_number')
                    ->label('Nomor PKS')
                    ->required(),
                DatePicker::make('starts_at')
                    ->label('Mulai masa include')
                    ->required(),
                DatePicker::make('ends_at')
                    ->label('Akhir masa include')
                    ->required(),
                Select::make('status')
                    ->label('Status kontrak')
                    ->options([
                        'include' => 'Masa include',
                        'subscription' => 'Berlangganan',
                        'ended' => 'Berakhir',
                    ])
                    ->default('include')
                    ->required(),
                Select::make('calculation_basis')
                    ->label('Basis hitungan SLA')
                    ->options([
                        'work_hours' => 'Jam kerja',
                        'calendar' => 'Jam kalender',
                    ])
                    ->default('work_hours')
                    ->required(),
                TextInput::make('service_months')
                    ->label('Lama layanan (bulan)')
                    ->numeric()
                    ->required()
                    ->default(12),
                TextInput::make('media_communication')
                    ->label('Media komunikasi'),
            ]);
    }
}
