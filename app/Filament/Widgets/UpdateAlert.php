<?php

namespace App\Filament\Widgets;

use App\Models\AppInstall;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UpdateAlert extends BaseWidget
{
    protected function getStats(): array
    {
        $latest = config('app_versions.latest');

        $total = AppInstall::whereNotNull('app_version')->count();
        $outdated = AppInstall::where('app_version', '<', $latest)->count();

        $percentage = $total > 0
            ? round(($outdated / $total) * 100, 1)
            : 0;

        return [
            Stat::make('النسخ القديمة', $outdated)
                ->description("{$percentage}% من المستخدمين يحتاجون تحديث")
                ->color($percentage > 30 ? 'danger' : 'warning')
                ->icon('heroicon-o-arrow-up-circle'),
        ];
    }
}
