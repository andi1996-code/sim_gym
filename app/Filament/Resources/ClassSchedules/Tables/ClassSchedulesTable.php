<?php

namespace App\Filament\Resources\ClassSchedules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ClassSchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('gymClass.name')
                    ->label('Kelas')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('instructor.name')
                    ->label('Instruktur')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('day')
                    ->label('Hari')
                    ->sortable(),
                TextColumn::make('start_time')
                    ->label('Mulai')
                    ->time(),
                TextColumn::make('end_time')
                    ->label('Selesai')
                    ->time(),
                TextColumn::make('capacity')
                    ->label('Kapasitas'),
                TextColumn::make('bookings_count')
                    ->label('Booking')
                    ->counts('bookings'),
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
