<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class PdfToWord extends BaseTool
{
    protected function getToolSlug(): string { return 'pdf-to-word'; }

    protected function getOptionsView(): string
    {
        return '<p class="text-muted small mb-0"><i class="bi bi-info-circle me-1"></i>Your PDF document will be converted to an editable Microsoft Word (.docx) file while maintaining text structure.</p>';
    }

    protected function getProcessOptions(): array
    {
        return [];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];

        $pdf = new PdfProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);

        $inputFile = $inputFiles[0];
        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '.docx';
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '.docx';

        if ($pdf->pdfToWord($inputFile['storage_path'], $outputPath)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }

        return [];
    }
}
