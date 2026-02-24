<?php

namespace App\Filament\Resources\MemberPackages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MemberPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required(),
                TextInput::make('duration_day')
                    ->label('Durasi (hari)')
                    ->required()
                    ->numeric(),
                TextInput::make('price')
                    ->label('Harga')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
            ]);
    }
}
