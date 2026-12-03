<?php

namespace App\Filament\DeskWidgets;

use App\Models\PurchaseOrderClinicRecord;
use App\Models\PurchaseOrderClinicParty;
use App\Models\PurchaseOrderClinicCash;
use App\Models\PurchaseOrderClinicCrew;
use App\Models\PurchaseOrderClinicSupply;
use App\Models\PurchaseOrderClinicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Purchase Order Clinic', (string) PurchaseOrderClinicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Purchase Order Clinic', (string) PurchaseOrderClinicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live party rows')->color('primary'),            Stat::make('Money · Brightandco', (string) PurchaseOrderClinicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Nairobi', (string) PurchaseOrderClinicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Purchase Order Clinic', (string) PurchaseOrderClinicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brightandco', (string) PurchaseOrderClinicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live diary rows')->color('primary'),
        ];
    }
}
