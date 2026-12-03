<?php

namespace App\Filament\DeskWidgets;

use App\Models\InvoiceClinicRecord;
use App\Models\InvoiceClinicParty;
use App\Models\InvoiceClinicCash;
use App\Models\InvoiceClinicCrew;
use App\Models\InvoiceClinicSupply;
use App\Models\InvoiceClinicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Invoice Clinic', (string) InvoiceClinicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Invoice Clinic', (string) InvoiceClinicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live party rows')->color('primary'),            Stat::make('Money · Silverandco', (string) InvoiceClinicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Auckland', (string) InvoiceClinicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Invoice Clinic', (string) InvoiceClinicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Silverandco', (string) InvoiceClinicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live diary rows')->color('primary'),
        ];
    }
}
