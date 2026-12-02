<?php

namespace App\Filament\DeskWidgets;

use App\Models\Booking;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Bookings', (string) Booking::query()->count())
                ->description('Bookingslot records')
                ->color('primary'),
        ];
    }
}
