<?php

namespace App\Filament\Resources\machines\Pages;

use App\Filament\Resources\machines\machinesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class Editmachines extends EditRecord
{
    protected static string $resource = machinesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
