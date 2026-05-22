<?php

namespace App\Filament\Resources\machines\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables;
use Filament\Tables\Table;

class machinesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // kolom tabel terdiri dari machine_code, department_id, machine_name, location, status, created_at
                Tables\Columns\TextColumn::make('machine_code')
                    ->label('Kode Mesin'),
                Tables\Columns\TextColumn::make('department_id')
                    ->label('ID Departemen'),
                Tables\Columns\TextColumn::make('machine_name')
                    ->label('Nama Mesin'),
                Tables\Columns\TextColumn::make('location')
                    ->label('Lokasi'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
