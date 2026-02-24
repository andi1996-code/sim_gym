<?php

namespace App\Filament\Widgets;

use App\Models\ClassBooking;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ClassPopularityWidget extends ChartWidget
{
    protected ?string $heading = 'Popularitas Kelas (Bulan Ini)';

    protected function getData(): array
    {
        $data = ClassBooking::select(
            DB::raw('COUNT(*) as count'),
            'gym_classes.name as class_name'
        )
            ->join('class_schedules', 'class_bookings.schedule_id', '=', 'class_schedules.id')
            ->join('gym_classes', 'class_schedules.class_id', '=', 'gym_classes.id')
            ->whereMonth('class_bookings.created_at', now()->month)
            ->groupBy('gym_classes.name')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Booking',
                    'data' => $data->pluck('count')->toArray(),
                    'backgroundColor' => ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'],
                ],
            ],
            'labels' => $data->pluck('class_name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
