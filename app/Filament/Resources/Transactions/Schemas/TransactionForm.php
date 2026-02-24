<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('invoice')
                    ->label('Invoice')
                    ->required(),
                TextInput::make('type')
                    ->label('Tipe')
                    ->required(),
                TextInput::make('member_id')
                    ->label('Member')
                    ->numeric(),
                TextInput::make('package_id')
                    ->label('Paket')
                    ->numeric(),
                TextInput::make('amount')
                    ->label('Jumlah')
                    ->required()
                    ->numeric(),
                TextInput::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->required(),
                TextInput::make('user_id')
                    ->label('Petugas')
                    ->required()
                    ->numeric(),
            ]);
    }
}
