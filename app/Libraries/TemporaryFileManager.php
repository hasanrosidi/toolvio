<?php

namespace App\Libraries;

use App\Models\ConversionJobModel;
use App\Models\ConversionFileModel;

class TemporaryFileManager
{
    protected ConversionJobModel $jobModel;
    protected ConversionFileModel $fileModel;

    public function __construct()
    {
        $this->jobModel  = new ConversionJobModel();
        $this->fileModel = new ConversionFileModel();
    }

    /**
     * Get output directory for a job
     */
    public function getOutputDir(int $jobId): string
    {
        $dir = WRITEPATH . 'uploads/output/' . $jobId;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }

    /**
     * Get input directory for a job
     */
    public function getInputDir(int $jobId): string
    {
        return WRITEPATH . 'uploads/input/' . $jobId;
    }

    /**
     * Clean up expired jobs and their files
     */
    public function cleanupExpired(): array
    {
        $expiredJobs = $this->jobModel->getExpiredJobs(50);
        $stats = ['jobs' => 0, 'files' => 0, 'bytes' => 0];

        foreach ($expiredJobs as $job) {
            // Delete input files
            $inputDir = $this->getInputDir($job['id']);
            $stats['bytes'] += $this->deleteDirectory($inputDir);

            // Delete output files
            $outputDir = $this->getOutputDir($job['id']);
            $stats['bytes'] += $this->deleteDirectory($outputDir);

            // Mark files as deleted in DB
            $this->fileModel->markDeleted($job['id']);

            // Update job status
            $this->jobModel->update($job['id'], [
                'status' => 'expired'
            ]);

            $stats['jobs']++;
        }

        return $stats;
    }

    /**
     * Calculate total storage usage
     */
    public function getStorageUsage(): array
    {
        $inputSize  = $this->getDirectorySize(WRITEPATH . 'uploads/input');
        $outputSize = $this->getDirectorySize(WRITEPATH . 'uploads/output');

        return [
            'input_bytes'  => $inputSize,
            'output_bytes' => $outputSize,
            'total_bytes'  => $inputSize + $outputSize,
            'total_human'  => $this->formatBytes($inputSize + $outputSize),
        ];
    }

    /**
     * Delete a directory and all its contents
     */
    public function deleteDirectory(string $dir): int
    {
        $bytesFreed = 0;

        if (!is_dir($dir)) {
            return 0;
        }

        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($files as $fileinfo) {
            if ($fileinfo->isDir()) {
                rmdir($fileinfo->getRealPath());
            } else {
                $bytesFreed += $fileinfo->getSize();
                unlink($fileinfo->getRealPath());
            }
        }

        rmdir($dir);

        return $bytesFreed;
    }

    /**
     * Get size of directory recursively
     */
    protected function getDirectorySize(string $dir): int
    {
        $size = 0;

        if (!is_dir($dir)) {
            return 0;
        }

        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($files as $file) {
            if ($file->isFile()) {
                $size += $file->getSize();
            }
        }

        return $size;
    }

    /**
     * Format bytes to human readable
     */
    public function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $factor = floor((strlen((string) $bytes) - 1) / 3);
        $factor = min($factor, count($units) - 1);

        return sprintf("%.{$precision}f", $bytes / pow(1024, $factor)) . ' ' . $units[$factor];
    }
}
