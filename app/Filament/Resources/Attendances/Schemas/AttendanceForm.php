<?php

namespace App\Filament\Resources\Attendances\Schemas;

use App\Models\Member;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('member_id')
                    ->label('Anggota')
                    ->options(Member::all()->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                DateTimePicker::make('check_in_at')
                    ->label('Check In')
                    ->default(now())
                    ->required(),
                DateTimePicker::make('check_out_at')
                    ->label('Check Out')
                    ->nullable(),
            ]);
    }
}
