<?php

namespace App\Filament\Resources\Migrations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MigrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('migration')
                    ->label('Nama Migration')
                    ->required()
                    ->maxLength(255),

                TextInput::make('batch')
                    ->label('Batch')
                    ->numeric()
                    ->required()
                    ->default(1)
                    ->minValue(1),
            ]);
    }
}