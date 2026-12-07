<?php

namespace App\Controllers\Tools;

use ZipArchive;

class UnzipFiles extends BaseTool
{
    protected function getToolSlug(): string { return 'unzip-files'; }

    protected function getOptionsView(): string
    {
        return '
        <div class="row g-3">
            <div class="col-md-6">
                <label for="zip_password" class="form-label text-white">ZIP Password (If encrypted)</label>
                <input type="password" class="form-control bg-dark text-white border-secondary" id="zip_password" name="zip_password" placeholder="Enter password if ZIP is encrypted">
                <div class="form-text text-muted"><i class="bi bi-key me-1"></i>Leave blank if ZIP has no password.</div>
            </div>
        </div>';
    }

    protected function getProcessOptions(): array
    {
        $password = (string) ($this->request->getPost('zip_password') ?? '');
        return ['zip_password' => trim($password)];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];

        $inputFile = $inputFiles[0];
        $password  = $options['zip_password'] ?? '';

        $outputDir  = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $extractDir = $outputDir . '/extracted';

        if (!is_dir($extractDir)) {
            mkdir($extractDir, 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($inputFile['storage_path']) === true) {
            if (!empty($password)) {
                $zip->setPassword($password);
            }

            $extracted = @$zip->extractTo($extractDir);
            $zip->close();

            if (!$extracted) {
                return [];
            }

            $extractedItems = [];
            $jobManager = new \App\Libraries\JobManager();
            $tmpManager = new \App\Libraries\TemporaryFileManager();

            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($extractDir),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );

            // Re-pack clean ZIP bundle for "Download All" option
            $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '_extracted.zip';
            $outputPath = $outputDir . '/' . $jobId . '_extracted.zip';

            $outZip = new ZipArchive();
            $outZip->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

            $fileIndex = 0;
            foreach ($files as $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = substr($filePath, strlen($extractDir) + 1);
                    $outZip->addFile($filePath, $relativePath);

                    // Register each extracted file in database output files
                    $jobManager->registerOutputFile($jobId, $filePath, $relativePath, $fileIndex + 1);

                    $extractedItems[] = [
                        'name'  => $relativePath,
                        'size'  => $tmpManager->formatBytes(filesize($filePath)),
                        'index' => $fileIndex + 1
                    ];
                    $fileIndex++;
                }
            }
            $outZip->close();

            if (file_exists($outputPath) && filesize($outputPath) > 0) {
                return [
                    'output_path'     => $outputPath,
                    'output_name'     => $outputName,
                    'extracted_files' => $extractedItems,
                ];
            }
        }

        return [];
    }
}
