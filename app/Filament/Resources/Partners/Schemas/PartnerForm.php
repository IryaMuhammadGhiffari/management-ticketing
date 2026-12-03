<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('regency')
                    ->required(),
                TextInput::make('pic_name')
                    ->required(),
                TextInput::make('pic_phone')
                    ->tel()
                    ->required(),
                Toggle::make('has_written_permission')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
