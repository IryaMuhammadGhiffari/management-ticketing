<?php

namespace App\Filament\Resources\Units\Schemas;

use App\Enums\ServiceStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('serial_number')
                    ->label('Nomor seri')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('type')
                    ->label('Tipe unit')
                    ->required(),
                Select::make('location_id')
                    ->label('Lokasi')
                    ->relationship('location', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('bast_date')
                    ->label('Tanggal BAST')
                    ->required(),
                DatePicker::make('service_end_date')
                    ->label('Akhir masa layanan')
                    ->required(),
                TextInput::make('app_version')
                    ->label('Versi aplikasi'),
                TextInput::make('mdm_id')
                    ->label('ID MDM')
                    ->helperText('Kosongkan bila integrasi MDM belum tersedia.'),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
                Select::make('service_status_override')
                    ->label('Koreksi status layanan')
                    ->helperText('Hanya Admin. Wajib alasan. Tercatat di audit log.')
                    ->options(ServiceStatus::class)
                    ->visible(fn () => auth()->user()?->hasRole('admin') ?? false),
                TextInput::make('service_status_override_reason')
                    ->label('Alasan koreksi')
                    ->visible(fn () => auth()->user()?->hasRole('admin') ?? false),
            ]);
    }
}
