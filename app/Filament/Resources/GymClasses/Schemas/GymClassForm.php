<?php

namespace App\Filament\Resources\GymClasses\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GymClassForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Kelas')
                    ->required(),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->nullable(),
            ]);
    }
}
