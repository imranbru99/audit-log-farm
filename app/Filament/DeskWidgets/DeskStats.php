<?php

namespace App\Filament\DeskWidgets;

use App\Models\AuditLogFarmRecord;
use App\Models\AuditLogFarmParty;
use App\Models\AuditLogFarmCash;
use App\Models\AuditLogFarmCrew;
use App\Models\AuditLogFarmSupply;
use App\Models\AuditLogFarmDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Audit Log Farm', (string) AuditLogFarmRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Audit Log Farm', (string) AuditLogFarmParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live party rows')->color('primary'),            Stat::make('Money · Hearthpost', (string) AuditLogFarmCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Cairo', (string) AuditLogFarmCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Audit Log Farm', (string) AuditLogFarmSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Hearthpost', (string) AuditLogFarmDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live diary rows')->color('primary'),
        ];
    }
}
