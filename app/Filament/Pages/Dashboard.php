<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Filament\Widgets\AppStats;
use App\Filament\Widgets\LatestInstalls;
use App\Filament\Widgets\InstallsChart;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use App\Services\UpdateNotificationService;

class Dashboard extends Page
{
    protected string $view = 'filament.pages.dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            AppStats::class,
        ];
    }

    protected function getWidgets(): array
{
    return [
        \App\Filament\Widgets\InstallsChart::class,
        \App\Filament\Widgets\AppVersionStats::class,
        \App\Filament\Widgets\LatestInstalls::class,
        \App\Filament\Widgets\AppStats::class,
        \App\Filament\Widgets\UpdateAlert::class,
    ];
}
protected function getHeaderActions(): array
{
    return [
        Action::make('forceUpdate')
            ->label('إرسال إشعار تحديث إجباري')
            ->icon('heroicon-o-bell-alert')
            ->color('danger')
            ->requiresConfirmation()
            ->action(function () {
                $devices = UpdateNotificationService::getOutdatedDevices();

                // 🔔 لاحقًا: إرسال FCM فعلي
                // الآن منطق إداري فقط

                Notification::make()
                    ->title('تحديث إجباري')
                    ->body('يرجى تحديث تطبيق حيدر نت للاستمرار بالخدمة')
                    ->success()
                    ->send();
            }),
    ];
}

}
