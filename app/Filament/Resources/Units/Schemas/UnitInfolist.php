<?php

namespace App\Filament\Resources\Units\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UnitInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('serial_number'),
                TextEntry::make('type'),
                TextEntry::make('location.name')
                    ->label('Location'),
                TextEntry::make('bast_date')
                    ->date(),
                TextEntry::make('service_end_date')
                    ->date(),
                TextEntry::make('service_status')
                    ->badge(),
                TextEntry::make('service_status_override')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('service_status_override_reason')
                    ->placeholder('-'),
                TextEntry::make('app_version')
                    ->placeholder('-'),
                TextEntry::make('mdm_id')
                    ->placeholder('-'),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
