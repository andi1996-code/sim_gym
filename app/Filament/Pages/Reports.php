<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AttendanceChartWidget;
use App\Filament\Widgets\ClassPopularityWidget;
use App\Filament\Widgets\FinanceReportWidget;
use App\Filament\Widgets\MembershipStatsWidget;
use Filament\Pages\Page;

class Reports extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';
    protected string $view = 'filament.pages.reports';
    protected static ?string $title = 'Laporan Dashboard';
    protected static ?string $navigationLabel = 'Laporan';
    protected static ?string $slug = 'reports';

    protected function getHeaderWidgets(): array
    {
        return [
            MembershipStatsWidget::class,
            FinanceReportWidget::class,
            AttendanceChartWidget::class,
            ClassPopularityWidget::class,
        ];
    }
}
