<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;

class AppConfigController extends Controller
{
    public function index(Request $request)
    {
        $settings = AppSetting::all()->keyBy('key');

        $currentVersion = $request->query('version');
        $minVersion = $settings['min_version_android']->value ?? null;

        $forceUpdate = false;

        if ($minVersion && $currentVersion) {
            $forceUpdate = version_compare($currentVersion, $minVersion, '<');
        }

        return response()->json([
            'force_update' => [
                'active' => $forceUpdate,
                'message' => $settings['force_update']->value
                    ?? 'يرجى تحديث تطبيق حيدر نت للاستمرار بالخدمة',
                'min_version' => $minVersion,
            ],

            'maintenance' => [
                'active' => (bool) ($settings['maintenance']->is_active ?? false),
                'message' => $settings['maintenance']->value ?? null,
            ],

            'in_app_ad' => [
                'active' => (bool) ($settings['in_app_ad']->is_active ?? false),
                'message' => $settings['in_app_ad']->value ?? null,
            ],
        ]);
    }
}
