<?php

namespace App\Filament\DeskWidgets;

use App\Models\SupplierManagerAutoRecord;
use App\Models\SupplierManagerAutoParty;
use App\Models\SupplierManagerAutoCash;
use App\Models\SupplierManagerAutoCrew;
use App\Models\SupplierManagerAutoSupply;
use App\Models\SupplierManagerAutoDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Supplier Manager Auto', (string) SupplierManagerAutoRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Supplier Manager Auto', (string) SupplierManagerAutoParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live party rows')->color('primary'),            Stat::make('Money · Timberloft', (string) SupplierManagerAutoCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Medellin', (string) SupplierManagerAutoCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Supplier Manager Auto', (string) SupplierManagerAutoSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Timberloft', (string) SupplierManagerAutoDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live diary rows')->color('primary'),
        ];
    }
}
