<?php

namespace App\Filament\Widgets;

use App\Models\AppInstall;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestInstalls extends BaseWidget
{
    protected static ?string $heading = 'آخر التثبيتات';

    protected function getTableQuery(): Builder
    {
        return AppInstall::query()->latest();
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('device_id')
                ->label('Device ID')
                ->limit(20),

            Tables\Columns\TextColumn::make('platform')
                ->label('Platform')
                ->badge(),

            Tables\Columns\TextColumn::make('app_version')
                ->label('Version'),

            Tables\Columns\TextColumn::make('first_install_at')
                ->label('Installed At')
                ->dateTime(),
        ];
    }
}
