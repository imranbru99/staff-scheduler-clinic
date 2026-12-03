<?php

namespace App\Filament\DeskWidgets;

use App\Models\StaffSchedulerClinicRecord;
use App\Models\StaffSchedulerClinicParty;
use App\Models\StaffSchedulerClinicCash;
use App\Models\StaffSchedulerClinicCrew;
use App\Models\StaffSchedulerClinicSupply;
use App\Models\StaffSchedulerClinicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Staff Scheduler Clinic', (string) StaffSchedulerClinicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Staff Scheduler Clinic', (string) StaffSchedulerClinicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Pebbleyard', (string) StaffSchedulerClinicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) StaffSchedulerClinicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Staff Scheduler Clinic', (string) StaffSchedulerClinicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pebbleyard', (string) StaffSchedulerClinicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
