<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuditLogger
{
    public static function log(
        string $action,
        ?string $target = null,
        ?string $description = null,
        ?Request $request = null
    ): void {
        AuditLog::create([
            'admin_id'   => Auth::id(),
            'action'     => $action,
            'target'     => $target,
            'description'=> $description,
            'ip'         => $request?->ip(),
        ]);
    }
}
