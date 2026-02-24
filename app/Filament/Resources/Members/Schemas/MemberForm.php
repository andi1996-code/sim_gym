<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Models\MemberPackage;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Actions\Action;
use Filament\Schemas\Schema;
use Carbon\Carbon;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('member_code')
                    ->label('Kode Member')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Akan di-generate otomatis'),
                TextInput::make('name')
                    ->label('Nama')
                    ->required(),
                TextInput::make('phone')
                    ->label('Telepon')
                    ->tel()
                    ->required(),
                Select::make('member_package_id')
                    ->label('Paket Member')
                    ->options(MemberPackage::all()->pluck('name', 'id'))
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        $startDate = $get('start_date');
                        if ($state && $startDate) {
                            $package = MemberPackage::find($state);
                            if ($package) {
                                $expiryDate = Carbon::parse($startDate)->addDays($package->duration_day);
                                $set('expired_date', $expiryDate->format('Y-m-d'));
                            }
                        }
                    }),
                DatePicker::make('start_date')
                    ->label('Mulai')
                    ->required()
                    ->default(now())
                    ->reactive()
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        $packageId = $get('member_package_id');
                        if ($packageId && $state) {
                            $package = MemberPackage::find($packageId);
                            if ($package) {
                                $expiryDate = Carbon::parse($state)->addDays($package->duration_day);
                                $set('expired_date', $expiryDate->format('Y-m-d'));
                            }
                        }
                    }),
                DatePicker::make('expired_date')
                    ->label('Berakhir')
                    ->disabled()
                    ->dehydrated(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'expired' => 'Kadaluarsa',
                        'suspended' => 'Ditangguhkan'
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }
}
