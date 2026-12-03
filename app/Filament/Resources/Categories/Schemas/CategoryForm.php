<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Enums\ResponsibleParty;
use App\Enums\SlaTreatment;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('subcategory'),
                Select::make('responsible_party')
                    ->options(ResponsibleParty::class)
                    ->default('egzy')
                    ->required(),
                Select::make('sla_treatment')
                    ->options(SlaTreatment::class)
                    ->default('running')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
