<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('regency')
                    ->required(),
                TextInput::make('province')
                    ->required(),
                TextInput::make('pic_name')
                    ->required(),
                TextInput::make('pic_phone')
                    ->tel()
                    ->required(),
                TextInput::make('whatsapp_group_name'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
