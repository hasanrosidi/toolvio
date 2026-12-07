<?php

namespace App\Controllers\Tools;

use App\Libraries\ImageProcessor;

class ConvertToWebp extends BaseTool
{
    protected function getToolSlug(): string { return 'convert-to-webp'; }

    protected function getOptionsView(): string
    {
        return '
        <div class="row g-3">
            <div class="col-md-6">
                <label for="webp_quality" class="form-label text-white">WebP Quality</label>
                <select class="form-select" id="webp_quality" name="webp_quality">
                    <option value="85" selected>High Quality (Recommended - 85%)</option>
                    <option value="95">Maximum Quality (95%)</option>
                    <option value="70">Compact Size (70%)</option>
                </select>
            </div>
        </div>
        <p class="text-muted small mt-2 mb-0"><i class="bi bi-filetype-webp me-1"></i>Convert your JPG or PNG images into Google\'s modern, lightweight WebP format.</p>';
    }

    protected function getProcessOptions(): array
    {
        $quality = (int) ($this->request->getPost('webp_quality') ?? 85);
        return ['quality' => $quality];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];

        $quality = $options['quality'] ?? 85;
        $inputFile = $inputFiles[0];

        $imageProc = new ImageProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);

        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '.webp';
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '.webp';

        if ($imageProc->convertToWebp($inputFile['storage_path'], $outputPath, $quality)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }

        return [];
    }
}
