<?php

namespace App\Filament\Widgets;

use App\Models\AppInstall;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class AppVersionStats extends ChartWidget
{
    protected ?string $heading = 'التثبيتات حسب نسخة التطبيق';

    protected function getData(): array
    {
        $versions = AppInstall::select(
                'app_version',
                DB::raw('COUNT(*) as total')
            )
            ->whereNotNull('app_version')
            ->groupBy('app_version')
            ->orderBy('app_version')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'عدد التثبيتات',
                    'data' => $versions->pluck('total')->toArray(),
                ],
            ],
            'labels' => $versions->pluck('app_version')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
