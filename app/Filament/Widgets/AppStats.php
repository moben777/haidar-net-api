<?php

namespace App\Filament\Widgets;

use App\Models\AppInstall;
use Illuminate\Support\Facades\DB;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AppStats extends BaseWidget
{
    protected function getStats(): array
    {
        $totalInstalls = AppInstall::count();

        $activeUsers = DB::table('app_users_status')
            ->where('is_active', true)
            ->count();

        $inactiveUsers = DB::table('app_users_status')
            ->where('is_active', false)
            ->count();

        return [
            Stat::make('عدد التثبيتات', $totalInstalls)
                ->description('إجمالي الأجهزة التي ثبتت التطبيق')
                ->icon('heroicon-o-device-phone-mobile'),

            Stat::make('المستخدمون النشطون', $activeUsers)
                ->description('فتحوا التطبيق مؤخرًا')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('المستخدمون غير النشطين', $inactiveUsers)
                ->description('لم يفتحوا التطبيق مؤخرًا')
                ->color('danger')
                ->icon('heroicon-o-x-circle'),
        ];
    }
}
