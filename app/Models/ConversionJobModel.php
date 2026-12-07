<?php

namespace App\Models;

use CodeIgniter\Model;

class ConversionJobModel extends Model
{
    protected $table            = 'conversion_jobs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'job_token', 'download_token', 'tool_id', 'tool_slug',
        'status', 'priority', 'input_file_count', 'total_input_size',
        'output_file_count', 'total_output_size', 'options_json', 'result_json',
        'ip_hash', 'user_agent_hash', 'attempts', 'max_attempts',
        'error_code', 'error_message', 'queued_at', 'started_at',
        'completed_at', 'expires_at'
    ];

    /**
     * Count active jobs (pending + processing)
     */
    public function countActiveJobs(): int
    {
        return $this->whereIn('status', ['pending', 'processing'])->countAllResults();
    }

    /**
     * Get job by token
     */
    public function getByJobToken(string $token): ?array
    {
        return $this->where('job_token', $token)->first();
    }

    /**
     * Get job by download token
     */
    public function getByDownloadToken(string $token): ?array
    {
        return $this->where('download_token', $token)
                    ->where('status', 'completed')
                    ->first();
    }

    /**
     * Get today's stats
     */
    public function getTodayStats(): array
    {
        $today = date('Y-m-d');

        return [
            'total'      => $this->where('DATE(created_at)', $today)->countAllResults(false),
            'completed'  => $this->where('DATE(created_at)', $today)->where('status', 'completed')->countAllResults(false),
            'failed'     => $this->where('DATE(created_at)', $today)->where('status', 'failed')->countAllResults(false),
            'pending'    => $this->where('status', 'pending')->countAllResults(false),
            'processing' => $this->where('status', 'processing')->countAllResults(false),
        ];
    }

    /**
     * Get expired jobs
     */
    public function getExpiredJobs(int $limit = 50): array
    {
        return $this->whereIn('status', ['completed', 'failed', 'pending'])
                    ->where('expires_at <', date('Y-m-d H:i:s'))
                    ->where('expires_at IS NOT NULL')
                    ->findAll($limit);
    }

    /**
     * Get most used tools
     */
    public function getMostUsedTools(int $limit = 5): array
    {
        return $this->select('tool_slug, COUNT(*) as usage_count')
                    ->groupBy('tool_slug')
                    ->orderBy('usage_count', 'DESC')
                    ->findAll($limit);
    }
}
