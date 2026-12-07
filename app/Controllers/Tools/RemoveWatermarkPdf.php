<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class RemoveWatermarkPdf extends BaseTool
{
    protected function getToolSlug(): string { return 'remove-watermark-pdf'; }

    protected function getOptionsView(): string
    {
        return '
        <div class="row g-3">
            <div class="col-md-8">
                <label for="watermark_text" class="form-label text-white">Watermark Text to Remove (Optional)</label>
                <input type="text" class="form-control bg-dark text-white border-secondary" id="watermark_text" name="watermark_text" placeholder="e.g. DRAFT, CONFIDENTIAL, SAMPLE or custom text">
                <div class="form-text text-muted"><i class="bi bi-info-circle me-1"></i>Leave blank to automatically detect and erase common draft, sample, and confidential stamps.</div>
            </div>
        </div>';
    }

    protected function getProcessOptions(): array
    {
        $watermarkText = (string) ($this->request->getPost('watermark_text') ?? '');
        return ['watermark_text' => trim($watermarkText)];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];

        $watermarkText = $options['watermark_text'] ?? '';
        $inputFile = $inputFiles[0];

        $pdfProc = new PdfProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);

        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '_clean.pdf';
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '_clean.pdf';

        if ($pdfProc->removeWatermarkPdf($inputFile['storage_path'], $outputPath, $watermarkText)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }

        return [];
    }
}
