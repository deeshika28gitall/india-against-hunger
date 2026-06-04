<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogger
{
    public function log(
        string $module,
        string $action,
        ?Model $subject = null,
        array $properties = [],
        ?Request $request = null,
        ?string $description = null
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => $request?->user()?->id,
            'module' => $module,
            'action' => $action,
            'description' => $description ?: sprintf('%s %s', $action, $module),
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'properties' => $properties,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }
}
