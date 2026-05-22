<?php

namespace App\Filament\Resources\departmens;

use App\Filament\Resources\departmens\Pages\Createdepartmens;
use App\Filament\Resources\departmens\Pages\Editdepartmens;
use App\Filament\Resources\departmens\Pages\Listdepartmens;
use App\Filament\Resources\departmens\Schemas\departmensForm;
use App\Filament\Resources\departmens\Tables\departmensTable;
use App\Models\departmens;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class departmensResource extends Resource
{
    protected static ?string $model = departmens::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return departmensForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return departmensTable::configure($table);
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
            'index' => Listdepartmens::route('/'),
            'create' => Createdepartmens::route('/create'),
            'edit' => Editdepartmens::route('/{record}/edit'),
        ];
    }
}
