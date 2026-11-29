<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditService
{
    /**
     * @param  array<string, mixed>  $details
     */
    public function log(
        ?User $actor,
        string $action,
        Model|string $entity,
        array $details = [],
        ?string $ipAddress = null,
    ): AuditLog {
        $entityType = $entity instanceof Model ? $entity->getMorphClass() : $entity;
        $entityId = $entity instanceof Model ? $entity->getKey() : null;

        return AuditLog::query()->create([
            'user_id' => $actor?->id,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'details' => $details,
            'ip_address' => $ipAddress ?? request()?->ip(),
        ]);
    }
}
