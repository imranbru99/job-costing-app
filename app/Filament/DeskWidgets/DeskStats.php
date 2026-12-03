<?php

namespace App\Filament\DeskWidgets;

use App\Models\JobCostingAppRecord;
use App\Models\JobCostingAppParty;
use App\Models\JobCostingAppCash;
use App\Models\JobCostingAppCrew;
use App\Models\JobCostingAppSupply;
use App\Models\JobCostingAppDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Job Costing App', (string) JobCostingAppRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Job Costing App', (string) JobCostingAppParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live party rows')->color('primary'),            Stat::make('Money · Silverforge', (string) JobCostingAppCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Taipei', (string) JobCostingAppCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Job Costing App', (string) JobCostingAppSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Silverforge', (string) JobCostingAppDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live diary rows')->color('primary'),
        ];
    }
}
