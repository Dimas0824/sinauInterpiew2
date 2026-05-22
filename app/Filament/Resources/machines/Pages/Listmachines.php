<?php

namespace App\Filament\Resources\machines\Pages;

use App\Filament\Resources\machines\machinesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class Listmachines extends ListRecords
{
    protected static string $resource = machinesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
