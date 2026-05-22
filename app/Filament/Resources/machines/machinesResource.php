<?php

namespace App\Filament\Resources\machines;

use App\Filament\Resources\machines\Pages\Createmachines;
use App\Filament\Resources\machines\Pages\Editmachines;
use App\Filament\Resources\machines\Pages\Listmachines;
use App\Filament\Resources\machines\Schemas\machinesForm;
use App\Filament\Resources\machines\Tables\machinesTable;
use App\Models\machines;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class machinesResource extends Resource
{
    protected static ?string $model = machines::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return machinesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return machinesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Listmachines::route('/'),
            'create' => Createmachines::route('/create'),
            'edit' => Editmachines::route('/{record}/edit'),
        ];
    }
}
