<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiCurrencyClinicRecord;
use App\Models\MultiCurrencyClinicParty;
use App\Models\MultiCurrencyClinicCash;
use App\Models\MultiCurrencyClinicCrew;
use App\Models\MultiCurrencyClinicSupply;
use App\Models\MultiCurrencyClinicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Currency Clinic', (string) MultiCurrencyClinicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Currency Clinic', (string) MultiCurrencyClinicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Juniperandco', (string) MultiCurrencyClinicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) MultiCurrencyClinicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Currency Clinic', (string) MultiCurrencyClinicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Juniperandco', (string) MultiCurrencyClinicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
