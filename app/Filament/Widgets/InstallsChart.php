<?php

namespace App\Filament\Widgets;

use App\Models\AppInstall;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class InstallsChart extends ChartWidget
{
    // ✅ Filament v3 الصحيح
    protected ?string $heading = 'التثبيتات (آخر 7 أيام)';

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $labels[] = $date->format('Y-m-d');
            $data[] = AppInstall::whereDate('first_install_at', $date)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Installs',
                    'data' => $data,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
