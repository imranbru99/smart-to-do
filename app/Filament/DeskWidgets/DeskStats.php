<?php

namespace App\Filament\DeskWidgets;

use App\Models\SiftTodo;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Sift', (string) SiftTodo::query()->count())
                ->description('Siftlist records')
                ->color('primary'),
        ];
    }
}
