<?php

namespace App\Services;

use App\Models\NotificationLog;
use Illuminate\Support\Facades\Auth;

class NotificationLogger
{
    public static function log(string $title, string $body, string $type): void
    {
        NotificationLog::create([
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'admin_id' => Auth::id(),
        ]);
    }
}
