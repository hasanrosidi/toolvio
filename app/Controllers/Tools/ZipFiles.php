<?php

namespace App\Controllers\Tools;

use ZipArchive;

class ZipFiles extends BaseTool
{
    protected function getToolSlug(): string { return 'zip-files'; }

    protected function getOptionsView(): string
    {
        return '
        <div class="row g-3">
            <div class="col-md-6">
                <label for="zip_filename" class="form-label text-white">ZIP Archive Name (Optional)</label>
                <input type="text" class="form-control bg-dark text-white border-secondary" id="zip_filename" name="zip_filename" placeholder="e.g. archive_files">
            </div>
            <div class="col-md-6">
                <label for="zip_password" class="form-label text-white">Password Protect (Optional)</label>
                <input type="password" class="form-control bg-dark text-white border-secondary" id="zip_password" name="zip_password" placeholder="Set password to encrypt ZIP">
                <div class="form-text text-muted"><i class="bi bi-shield-lock me-1"></i>Uses strong AES-256 encryption.</div>
            </div>
        </div>';
    }

    protected function getProcessOptions(): array
    {
        $zipName = (string) ($this->request->getPost('zip_filename') ?? '');
        $password = (string) ($this->request->getPost('zip_password') ?? '');

        return [
            'zip_filename' => trim($zipName),
            'zip_password' => trim($password),
        ];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];

        $customName = !empty($options['zip_filename']) ? $options['zip_filename'] : 'archive';
        $customName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $customName);
        $outputName = $customName . '.zip';
        $password   = $options['zip_password'] ?? '';

        $outputDir  = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $outputPath = $outputDir . '/' . $jobId . '_bundled.zip';

        $zip = new ZipArchive();
        if ($zip->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            if (!empty($password)) {
                $zip->setPassword($password);
            }

            foreach ($inputFiles as $file) {
                if (file_exists($file['storage_path'])) {
                    $entryName = $file['original_name'];
                    $zip->addFile($file['storage_path'], $entryName);

                    if (!empty($password) && defined('ZipArchive::EM_AES_256')) {
                        $zip->setEncryptionName($entryName, ZipArchive::EM_AES_256, $password);
                    }
                }
            }
            $zip->close();

            if (file_exists($outputPath) && filesize($outputPath) > 0) {
                return [
                    'output_path' => $outputPath,
                    'output_name' => $outputName,
                ];
            }
        }

        return [];
    }
}
