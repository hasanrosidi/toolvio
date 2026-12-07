<?php

namespace App\Models;

use CodeIgniter\Model;

class ToolDailyStatisticModel extends Model
{
    protected $table            = 'tool_daily_statistics';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'tool_id', 'statistic_date', 'page_views', 'unique_sessions',
        'uploads_selected', 'uploads_completed', 'uploads_rejected',
        'conversions_started', 'conversions_completed', 'conversions_failed',
        'downloads_started', 'downloads_completed',
        'total_input_files', 'total_output_files',
        'total_input_bytes', 'total_output_bytes', 'total_processing_ms'
    ];
}
