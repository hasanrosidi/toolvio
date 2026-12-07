<?php

namespace App\Models;

use CodeIgniter\Model;

class ConsentLogModel extends Model
{
    protected $table            = 'consent_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'consent_token', 'session_id_hash', 'ip_hash',
        'necessary_allowed', 'analytics_allowed', 'advertising_allowed',
        'consent_action', 'policy_version', 'consented_at', 'updated_at', 'expires_at'
    ];
}
