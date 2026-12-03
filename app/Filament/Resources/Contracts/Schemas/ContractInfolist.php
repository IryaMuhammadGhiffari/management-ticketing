<?php

namespace App\Filament\Resources\Contracts\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContractInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('client.name')
                    ->label('Client'),
                TextEntry::make('pks_number'),
                TextEntry::make('starts_at')
                    ->date(),
                TextEntry::make('ends_at')
                    ->date(),
                TextEntry::make('status'),
                TextEntry::make('calculation_basis'),
                TextEntry::make('service_months')
                    ->numeric(),
                TextEntry::make('media_communication')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
