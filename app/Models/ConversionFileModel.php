<?php

namespace App\Models;

use CodeIgniter\Model;

class ConversionFileModel extends Model
{
    protected $table            = 'conversion_files';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'job_id', 'file_role', 'original_name', 'stored_name',
        'storage_path', 'extension', 'mime_type', 'file_size',
        'page_count', 'file_order', 'checksum_sha256', 'is_deleted',
        'deleted_at', 'created_at'
    ];

    /**
     * Get files by job ID and role
     */
    public function getByJobAndRole(int $jobId, string $role = 'input'): array
    {
        return $this->where('job_id', $jobId)
                    ->where('file_role', $role)
                    ->where('is_deleted', 0)
                    ->orderBy('file_order', 'ASC')
                    ->findAll();
    }

    /**
     * Get output files for a job
     */
    public function getOutputFiles(int $jobId): array
    {
        return $this->getByJobAndRole($jobId, 'output');
    }

    /**
     * Mark files as deleted
     */
    public function markDeleted(int $jobId): bool
    {
        return $this->where('job_id', $jobId)
                    ->set([
                        'is_deleted' => 1,
                        'deleted_at' => date('Y-m-d H:i:s')
                    ])
                    ->update();
    }
}
