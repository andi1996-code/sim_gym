<?php

namespace App\Filament\Resources\ClassBookings\Schemas;

use App\Models\ClassSchedule;
use App\Models\Member;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Closure;

class ClassBookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('schedule_id')
                    ->label('Jadwal Kelas')
                    ->options(function () {
                        return ClassSchedule::with('gymClass')
                            ->get()
                            ->mapWithKeys(function ($schedule) {
                                return [$schedule->id => "{$schedule->gymClass->name} - {$schedule->day} (" . date('H:i', strtotime($schedule->start_time)) . ")"];
                            });
                    })
                    ->required()
                    ->reactive(),
                Select::make('member_id')
                    ->label('Anggota')
                    ->options(Member::all()->pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->rules([
                        fn (Get $get): Closure => function (string $attribute, $value, Closure $fail) {
                            $member = Member::find($value);
                            if (!$member || !$member->isActive()) {
                                $fail('Anggota tidak aktif atau sudah kadaluarsa.');
                            }
                        },
                    ])
                    ->rules([
                        fn (Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                            $scheduleId = $get('schedule_id');
                            if ($scheduleId) {
                                $schedule = ClassSchedule::find($scheduleId);
                                if ($schedule && $schedule->bookings()->count() >= $schedule->capacity) {
                                    $fail('Kapasitas kelas sudah penuh.');
                                }
                            }
                        },
                    ]),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Dikonfirmasi',
                        'attended' => 'Hadir',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
