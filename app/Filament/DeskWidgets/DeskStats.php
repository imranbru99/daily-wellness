<?php

namespace App\Filament\DeskWidgets;

use App\Models\WellCheck;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Wellness', (string) WellCheck::query()->count())
                ->description('Wellday records')
                ->color('primary'),
        ];
    }
}
