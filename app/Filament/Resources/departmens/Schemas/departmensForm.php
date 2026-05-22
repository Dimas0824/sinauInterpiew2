<?php

namespace App\Filament\Resources\departmens\Schemas;

use Filament\Forms\Components;
use Filament\Schemas\Schema;

class departmensForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\TextInput::make('name')
                    ->label('Nama Departemen')
                    ->required()
                    ->maxLength(255),
                Components\TextInput::make('code')
                    ->label('Kode Departemen')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
            ]);
    }
}
