<?php

namespace App\Libraries;

use App\Models\ConversionJobModel;
use App\Models\ConversionFileModel;
use App\Models\SettingModel;

class JobManager
{
    protected ConversionJobModel $jobModel;
    protected ConversionFileModel $fileModel;
    protected SettingModel $settingModel;

    public function __construct()
    {
        $this->jobModel     = new ConversionJobModel();
        $this->fileModel    = new ConversionFileModel();
        $this->settingModel = new SettingModel();
    }

    /**
     * Check if queue can accept new jobs
     */
    public function canAcceptJob(): bool
    {
        $maxQueue   = $this->settingModel->getValue('max_queue_jobs', 10);
        $activeJobs = $this->jobModel->countActiveJobs();

        return $activeJobs < $maxQueue;
    }

    /**
     * Create a new conversion job
     */
    public function createJob(string $toolSlug, ?int $toolId = null, array $options = []): array
    {
        $request         = service('request');
        $lifetimeMinutes = $this->settingModel->getValue('temporary_file_lifetime_minutes', 30);

        $jobToken = $this->generateToken(36);

        $jobData = [
            'job_token'       => $jobToken,
            'tool_id'         => $toolId,
            'tool_slug'       => $toolSlug,
            'status'          => 'pending',
            'priority'        => 5,
            'options_json'    => !empty($options) ? json_encode($options) : null,
            'ip_hash'         => hash('sha256', $request->getIPAddress()),
            'user_agent_hash' => hash('sha256', $request->getUserAgent()->getAgentString()),
            'attempts'        => 0,
            'max_attempts'    => 1,
            'queued_at'       => date('Y-m-d H:i:s'),
            'expires_at'      => date('Y-m-d H:i:s', strtotime("+{$lifetimeMinutes} minutes")),
        ];

        $jobId = $this->jobModel->insert($jobData);

        return [
            'id'        => $jobId,
            'job_token' => $jobToken,
        ];
    }

    /**
     * Register input file for a job
     */
    public function registerInputFile(int $jobId, $file, int $order = 0): int
    {
        $storedName = $file->getRandomName();
        $inputDir   = WRITEPATH . 'uploads/input/' . $jobId;

        if (!is_dir($inputDir)) {
            mkdir($inputDir, 0755, true);
        }

        $destFile = $inputDir . '/' . $storedName;
        $file->move($inputDir, $storedName);

        $mimeType = null;
        if (file_exists($destFile)) {
            try {
                $mimeType = @mime_content_type($destFile);
            } catch (\Throwable $t) {
                $mimeType = null;
            }
        }
        if (empty($mimeType)) {
            $mimeType = $file->getClientMimeType() ?: 'application/octet-stream';
        }

        $fileData = [
            'job_id'          => $jobId,
            'file_role'       => 'input',
            'original_name'   => $file->getClientName(),
            'stored_name'     => $storedName,
            'storage_path'    => $destFile,
            'extension'       => strtolower($file->getClientExtension() ?: pathinfo($destFile, PATHINFO_EXTENSION)),
            'mime_type'       => $mimeType,
            'file_size'       => file_exists($destFile) ? filesize($destFile) : $file->getSize(),
            'file_order'      => $order,
            'checksum_sha256' => file_exists($destFile) ? hash_file('sha256', $destFile) : null,
            'created_at'      => date('Y-m-d H:i:s'),
        ];

        return (int) $this->fileModel->insert($fileData);
    }

    /**
     * Register output file for a job
     */
    public function registerOutputFile(int $jobId, string $filePath, string $originalName, int $order = 0): int
    {
        $mimeType = null;
        if (file_exists($filePath)) {
            try {
                $mimeType = @mime_content_type($filePath);
            } catch (\Throwable $t) {
                $mimeType = null;
            }
        }

        $fileData = [
            'job_id'        => $jobId,
            'file_role'     => 'output',
            'original_name' => $originalName,
            'stored_name'   => basename($filePath),
            'storage_path'  => $filePath,
            'extension'     => strtolower(pathinfo($filePath, PATHINFO_EXTENSION)),
            'mime_type'     => $mimeType ?: 'application/octet-stream',
            'file_size'     => file_exists($filePath) ? filesize($filePath) : 0,
            'file_order'    => $order,
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        return (int) $this->fileModel->insert($fileData);
    }

    /**
     * Mark job as processing
     */
    public function markProcessing(int $jobId): void
    {
        $this->jobModel->update($jobId, [
            'status'     => 'processing',
            'started_at' => date('Y-m-d H:i:s'),
            'attempts'   => 1,
        ]);
    }

    /**
     * Mark job as completed and generate download token
     */
    public function markCompleted(int $jobId, int $outputFileCount = 1, int $totalOutputSize = 0): string
    {
        $downloadToken = $this->generateToken(64);

        $this->jobModel->update($jobId, [
            'status'            => 'completed',
            'download_token'    => $downloadToken,
            'completed_at'      => date('Y-m-d H:i:s'),
            'output_file_count' => $outputFileCount,
            'total_output_size' => $totalOutputSize,
        ]);

        return $downloadToken;
    }

    /**
     * Mark job as failed
     */
    public function markFailed(int $jobId, string $errorCode = '', string $errorMessage = ''): void
    {
        $this->jobModel->update($jobId, [
            'status'        => 'failed',
            'error_code'    => $errorCode,
            'error_message' => $errorMessage,
            'completed_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Generate a random token
     */
    protected function generateToken(int $length): string
    {
        if ($length <= 36) {
            return sprintf(
                '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000,
                mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );
        }

        return bin2hex(random_bytes($length / 2));
    }
}
