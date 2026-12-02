<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailAccountingRecord;
use App\Models\RetailAccountingParty;
use App\Models\RetailAccountingCash;
use App\Models\RetailAccountingCrew;
use App\Models\RetailAccountingSupply;
use App\Models\RetailAccountingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Accounting', (string) RetailAccountingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Accounting', (string) RetailAccountingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live party rows')->color('primary'),            Stat::make('Money · Orchardlane', (string) RetailAccountingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Jakarta', (string) RetailAccountingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Accounting', (string) RetailAccountingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Orchardlane', (string) RetailAccountingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live diary rows')->color('primary'),
        ];
    }
}
