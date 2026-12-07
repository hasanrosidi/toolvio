<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class WatermarkPdf extends BaseTool
{
    protected function getToolSlug(): string { return 'watermark-pdf'; }

    protected function getOptionsView(): string
    {
        return '
        <div class="row g-3">
            <div class="col-md-6">
                <label for="watermark_text" class="form-label text-white">Watermark Text *</label>
                <input type="text" class="form-control" id="watermark_text" name="watermark_text" value="CONFIDENTIAL" placeholder="e.g. CONFIDENTIAL or SAMPLE" required>
            </div>
            <div class="col-md-3">
                <label for="watermark_opacity" class="form-label text-white">Opacity</label>
                <select class="form-select" id="watermark_opacity" name="watermark_opacity">
                    <option value="light">Light (Subtle)</option>
                    <option value="medium" selected>Medium (Standard)</option>
                    <option value="dark">Dark (Prominent)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="watermark_angle" class="form-label text-white">Rotation Angle</label>
                <select class="form-select" id="watermark_angle" name="watermark_angle">
                    <option value="45" selected>Diagonal (45°)</option>
                    <option value="0">Horizontal (0°)</option>
                    <option value="90">Vertical (90°)</option>
                </select>
            </div>
        </div>
        <p class="text-muted small mt-2 mb-0"><i class="bi bi-info-circle me-1"></i>Your custom text watermark will be stamped across all pages of your PDF document.</p>';
    }

    protected function getProcessOptions(): array
    {
        $text = trim((string) $this->request->getPost('watermark_text'));
        $opacity = (string) ($this->request->getPost('watermark_opacity') ?? 'medium');
        $angle = (int) ($this->request->getPost('watermark_angle') ?? 45);

        if (empty($text)) {
            throw new \RuntimeException('Please enter a watermark text.');
        }

        return [
            'text'    => $text,
            'opacity' => $opacity,
            'angle'   => $angle,
        ];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];

        $text = $options['text'] ?? 'CONFIDENTIAL';
        $opacity = $options['opacity'] ?? 'medium';
        $angle = (int) ($options['angle'] ?? 45);

        $pdf = new PdfProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);

        $inputFile = $inputFiles[0];
        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '_watermarked.pdf';
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '_watermarked.pdf';

        if ($pdf->watermarkPdf($inputFile['storage_path'], $outputPath, $text, $opacity, $angle)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }

        return [];
    }
}
