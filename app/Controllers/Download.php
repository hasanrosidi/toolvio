<?php

namespace App\Controllers;

use App\Models\ConversionJobModel;
use App\Models\ConversionFileModel;

class Download extends BaseController
{
    public function index(string $token, ?int $fileIndex = null)
    {
        $jobModel  = new ConversionJobModel();
        $fileModel = new ConversionFileModel();

        // Find job by download token
        $job = $jobModel->getByDownloadToken($token);

        if (!$job) {
            return view('errors/html/error_404', [
                'message' => 'Download link not found or has expired.'
            ]);
        }

        // Check expiration
        if (!empty($job['expires_at']) && strtotime($job['expires_at']) < time()) {
            return view('errors/html/error_404', [
                'message' => 'This download link has expired. Files are automatically removed after 30 minutes.'
            ]);
        }

        // Get output files
        $outputFiles = $fileModel->getOutputFiles($job['id']);

        if (empty($outputFiles)) {
            return view('errors/html/error_404', [
                'message' => 'Output file not found. It may have been cleaned up.'
            ]);
        }

        $file = $outputFiles[0];

        if ($fileIndex !== null && isset($outputFiles[$fileIndex])) {
            $file = $outputFiles[$fileIndex];
        }

        // Check file exists on disk
        if (!file_exists($file['storage_path'])) {
            return view('errors/html/error_404', [
                'message' => 'File not found on server. It may have been cleaned up.'
            ]);
        }

        // Force download
        $downloadName = $file['original_name'] ?? basename($file['stored_name']);

        // Analytics Event: download_completed
        (new \App\Libraries\AnalyticsTracker())->recordEvent('download_completed', [
            'tool_slug' => $job['tool_slug'] ?? null,
            'metadata'  => [
                'download_file_size' => filesize($file['storage_path']),
            ]
        ], $this->request);

        return $this->response
            ->setHeader('Content-Type', $file['mime_type'] ?? 'application/octet-stream')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $downloadName . '"')
            ->setHeader('Content-Length', (string) filesize($file['storage_path']))
            ->setHeader('Cache-Control', 'no-cache, must-revalidate')
            ->setBody(file_get_contents($file['storage_path']));
    }
}
