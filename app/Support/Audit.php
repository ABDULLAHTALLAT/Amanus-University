<?php

namespace App\Support;

use App\Models\ActivityLog;

/**
 * Writes entries to the activity log.
 *
 * @author abdullah
 */
final class Audit
{
    public static function log(string $action, ?string $subject = null, ?int $userId = null): void
    {
        ActivityLog::query()->create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'subject' => $subject === null ? null : mb_substr($subject, 0, 255),
            'ip_address' => request()->ip(),
            'user_agent' => mb_substr((string) request()->userAgent(), 0, 500),
        ]);
    }
}
