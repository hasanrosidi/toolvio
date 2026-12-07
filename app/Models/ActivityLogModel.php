<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table            = 'activity_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'user_id', 'action', 'entity_type', 'entity_id',
        'description', 'ip_hash', 'metadata_json', 'created_at'
    ];

    /**
     * Log an activity
     */
    public function log(string $action, ?int $userId = null, ?string $entityType = null, ?int $entityId = null, ?string $description = null, ?array $metadata = null): bool
    {
        return (bool) $this->insert([
            'user_id'       => $userId,
            'action'        => $action,
            'entity_type'   => $entityType,
            'entity_id'     => $entityId,
            'description'   => $description,
            'ip_hash'       => hash('sha256', service('request')->getIPAddress()),
            'metadata_json' => $metadata ? json_encode($metadata) : null,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }
}
