<?php

namespace App\Filament\DeskWidgets;

use App\Models\LifePulse;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Pulse', (string) LifePulse::query()->count())
                ->description('Lifeboard records')
                ->color('primary'),
        ];
    }
}
