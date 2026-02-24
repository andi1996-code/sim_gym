<?php

namespace App\Filament\Resources\ClassSchedules\Schemas;

use App\Models\GymClass;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class ClassScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('class_id')
                    ->label('Kelas')
                    ->options(GymClass::all()->pluck('name', 'id'))
                    ->required(),
                Select::make('instructor_id')
                    ->label('Instruktur')
                    ->options(User::where('role', 'instruktur')->pluck('name', 'id'))
                    ->required(),
                Select::make('day')
                    ->label('Hari')
                    ->options([
                        'Monday' => 'Senin',
                        'Tuesday' => 'Selasa',
                        'Wednesday' => 'Rabu',
                        'Thursday' => 'Kamis',
                        'Friday' => 'Jumat',
                        'Saturday' => 'Sabtu',
                        'Sunday' => 'Minggu',
                    ])
                    ->required(),
                TimePicker::make('start_time')
                    ->label('Jam Mulai')
                    ->required(),
                TimePicker::make('end_time')
                    ->label('Jam Selesai')
                    ->required(),
                TextInput::make('capacity')
                    ->label('Kapasitas')
                    ->numeric()
                    ->default(20)
                    ->required(),
            ]);
    }
}
