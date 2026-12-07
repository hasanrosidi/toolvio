<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class CompressPdf extends BaseTool
{
    protected function getToolSlug(): string { return 'compress-pdf'; }

    protected function getOptionsView(): string
    {
        return '
        <div class="row g-3">
            <div class="col-md-6">
                <label for="compression_level" class="form-label text-white">Compression Level</label>
                <select class="form-select" id="compression_level" name="compression_level">
                    <option value="recommended" selected>Recommended (Good quality, high compression)</option>
                    <option value="less">Less Compression (High quality, moderate size reduction)</option>
                    <option value="extreme">Extreme Compression (Low quality, maximum size reduction)</option>
                </select>
            </div>
        </div>
        <p class="text-muted small mt-2 mb-0"><i class="bi bi-arrows-collapse me-1"></i>Optimize your PDF file size for fast email sharing and uploading.</p>';
    }

    protected function getProcessOptions(): array
    {
        $level = (string) ($this->request->getPost('compression_level') ?? 'recommended');
        return ['level' => $level];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];

        $level = $options['level'] ?? 'recommended';
        $pdf = new PdfProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);

        $inputFile = $inputFiles[0];
        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '_compressed.pdf';
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '_compressed.pdf';

        if ($pdf->compressPdf($inputFile['storage_path'], $outputPath, $level)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }

        return [];
    }
}
