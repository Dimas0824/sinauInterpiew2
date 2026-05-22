<?php

namespace App\Filament\Resources\departmens\Pages;

use App\Filament\Resources\departmens\departmensResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class Listdepartmens extends ListRecords
{
    protected static string $resource = departmensResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
