<?php

namespace App\Filament\DeskWidgets;

use App\Models\RestaurantKpiRecord;
use App\Models\RestaurantKpiParty;
use App\Models\RestaurantKpiCash;
use App\Models\RestaurantKpiCrew;
use App\Models\RestaurantKpiSupply;
use App\Models\RestaurantKpiDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Restaurant KPI', (string) RestaurantKpiRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Restaurant KPI', (string) RestaurantKpiParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live party rows')->color('primary'),            Stat::make('Money · Pebbledesk', (string) RestaurantKpiCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Kathmandu', (string) RestaurantKpiCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Restaurant KPI', (string) RestaurantKpiSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pebbledesk', (string) RestaurantKpiDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live diary rows')->color('primary'),
        ];
    }
}
