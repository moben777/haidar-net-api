<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppInstall;

class AppPingController extends Controller
{
    public function ping(Request $request)
    {
        $request->validate([
            'device_id' => 'required|string',
            'platform' => 'nullable|string',
            'app_version' => 'nullable|string',
        ]);

        AppInstall::updateOrCreate(
            ['device_id' => $request->device_id],
            [
                'platform' => $request->platform ?? 'android',
                'app_version' => $request->app_version,
                'last_open_at' => now(),
            ]
        );

        return response()->json([
            'status' => 'ok',
        ]);
    }
}
