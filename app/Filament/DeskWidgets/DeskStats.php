<?php

namespace App\Filament\DeskWidgets;

use App\Models\ViewingSchedulerRecord;
use App\Models\ViewingSchedulerParty;
use App\Models\ViewingSchedulerCash;
use App\Models\ViewingSchedulerCrew;
use App\Models\ViewingSchedulerSupply;
use App\Models\ViewingSchedulerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Viewing Scheduler', (string) ViewingSchedulerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Viewing Scheduler', (string) ViewingSchedulerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Fieldtable', (string) ViewingSchedulerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) ViewingSchedulerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Viewing Scheduler', (string) ViewingSchedulerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fieldtable', (string) ViewingSchedulerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}
