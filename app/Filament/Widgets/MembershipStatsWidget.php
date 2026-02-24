<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MembershipStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Anggota', Member::count()),
            Stat::make('Anggota Aktif', Member::where('status', 'active')->count())
                ->color('success'),
            Stat::make('Anggota Kadaluarsa', Member::where('status', 'expired')->count())
                ->color('danger'),
        ];
    }
}
