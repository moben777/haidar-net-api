<?php

namespace App\Services;

use App\Models\AppSetting;

class AppControlService
{
    public static function set(string $key, ?string $value = null, bool $active = true): void
    {
        AppSetting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'is_active' => $active]
        );
    }

    public static function get(string $key): ?AppSetting
    {
        return AppSetting::where('key', $key)->first();
    }
}
