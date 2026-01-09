<?php

namespace App\Services;

use App\Models\AppInstall;

class UpdateNotificationService
{
    public static function getOutdatedDevices(): array
    {
        $latest = config('app_versions.latest');

        return AppInstall::whereNotNull('app_version')
            ->where('app_version', '<', $latest)
            ->pluck('device_id')
            ->toArray();
    }
}
