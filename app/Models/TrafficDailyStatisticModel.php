<?php

namespace App\Models;

use CodeIgniter\Model;

class TrafficDailyStatisticModel extends Model
{
    protected $table            = 'traffic_daily_statistics';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'statistic_date', 'page_views', 'unique_sessions',
        'direct_sessions', 'organic_sessions', 'referral_sessions', 'social_sessions',
        'mobile_sessions', 'desktop_sessions', 'tablet_sessions',
        'conversion_sessions', 'download_sessions'
    ];
}
