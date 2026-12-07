<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class DeletePdfPages extends BaseTool
{
    protected function getToolSlug(): string { return 'delete-pdf-pages'; }

    protected function getOptionsView(): string
    {
        return '<div class="mb-3">
            <label class="form-label">Pages to Delete (e.g. 1, 3, 5-7)</label>
            <input type="text" name="pages" class="form-control" placeholder="1, 3, 5-7" required>
            <div class="form-text" style="color: var(--text-muted);">Enter page numbers separated by commas. Use ranges like 5-7.</div>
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
        $outputPath = $outputDir . '/pages_deleted.pdf';

        if ($pdf->deletePages($inputFiles[0]['storage_path'], $outputPath, $options['pages'])) {
            return ['output_path' => $outputPath, 'output_name' => 'pages_deleted.pdf'];
        }
        return [];
    }
}
