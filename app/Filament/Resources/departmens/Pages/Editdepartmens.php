<?php

namespace App\Filament\Resources\departmens\Pages;

use App\Filament\Resources\departmens\departmensResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class Editdepartmens extends EditRecord
{
    protected static string $resource = departmensResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
