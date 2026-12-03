<?php

namespace App\Filament\DeskWidgets;

use App\Models\FarmFormBuilderRecord;
use App\Models\FarmFormBuilderParty;
use App\Models\FarmFormBuilderCash;
use App\Models\FarmFormBuilderCrew;
use App\Models\FarmFormBuilderSupply;
use App\Models\FarmFormBuilderDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Farm Form Builder', (string) FarmFormBuilderRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Farm Form Builder', (string) FarmFormBuilderParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live party rows')->color('primary'),            Stat::make('Money · Beaconpost', (string) FarmFormBuilderCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Oslo', (string) FarmFormBuilderCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Farm Form Builder', (string) FarmFormBuilderSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Beaconpost', (string) FarmFormBuilderDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live diary rows')->color('primary'),
        ];
    }
}
