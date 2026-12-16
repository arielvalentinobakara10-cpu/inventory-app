<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogger
{
    public static function record(
        string $module,
        string $action,
        string $description,
        ?User $user = null,
        ?Request $request = null,
        ?array $before = null,
        ?array $after = null
    ): void {
        $actor = $user ?? auth()->user();
        $req = $request ?? request();

        AuditLog::create([
            'user_id'           => $actor?->id,
            'username_snapshot' => $actor?->username ?? 'guest',
            'module'            => $module,
            'action'            => $action,
            'description'       => $description,
            'ip_address'        => $req?->ip(),
            'before_data'       => $before !== null ? json_encode($before, JSON_UNESCAPED_UNICODE) : null,
            'after_data'        => $after !== null ? json_encode($after, JSON_UNESCAPED_UNICODE) : null,
            'created_at'        => now(),
        ]);
    }
}