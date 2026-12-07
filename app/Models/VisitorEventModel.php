<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitorEventModel extends Model
{
    protected $table            = 'visitor_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'event_name', 'page_path', 'page_type', 'tool_slug',
        'anonymous_visitor_id', 'session_id_hash', 'ip_hash',
        'device_type', 'browser_family', 'operating_system',
        'country_code', 'referrer_domain', 'metadata_json',
        'consent_category', 'created_at'
    ];
}
