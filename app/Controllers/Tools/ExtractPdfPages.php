<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class ExtractPdfPages extends BaseTool
{
    protected function getToolSlug(): string { return 'extract-pdf-pages'; }

    protected function getOptionsView(): string
    {
        return '<div class="mb-3">
            <label class="form-label">Pages to Extract (e.g. 1-3, 5, 8)</label>
            <input type="text" name="pages" class="form-control" placeholder="1-3, 5, 8" required>
            <div class="form-text" style="color: var(--text-muted);">Enter page numbers or ranges to extract into a new PDF.</div>
        </div>';
    }

    protected function getProcessOptions(): array
    {
        return ['pages' => $this->request->getPost('pages') ?? ''];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        $pdf = new PdfProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $outputPath = $outputDir . '/extracted_pages.pdf';

        if ($pdf->extractPages($inputFiles[0]['storage_path'], $outputPath, $options['pages'])) {
            return ['output_path' => $outputPath, 'output_name' => 'extracted_pages.pdf'];
        }
        return [];
    }
}
