<?php

namespace App\Filament\Desk\BookingResource\Pages;

use App\Filament\Desk\BookingResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = BookingResource::class;
}
