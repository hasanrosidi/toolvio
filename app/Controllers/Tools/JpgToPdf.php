<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class JpgToPdf extends BaseTool
{
    protected function getToolSlug(): string { return 'jpg-to-pdf'; }

    protected function getOptionsView(): string
    {
        return '<div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Page Size</label>
                <select name="page_size" class="form-select">
                    <option value="A4">A4</option>
                    <option value="LETTER">Letter</option>
                    <option value="LEGAL">Legal</option>
                    <option value="A3">A3</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Orientation</label>
                <select name="orientation" class="form-select">
                    <option value="P">Portrait</option>
                    <option value="L">Landscape</option>
                    <option value="auto">Auto (based on image)</option>
                </select>
            </div>
        </div>';
    }

    protected function getProcessOptions(): array
    {
        return [
            'page_size'   => $this->request->getPost('page_size') ?? 'A4',
            'orientation' => $this->request->getPost('orientation') ?? 'P',
        ];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        $pdf = new PdfProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $outputPath = $outputDir . '/images.pdf';
        $imagePaths = array_column($inputFiles, 'storage_path');

        if ($pdf->jpgToPdf($imagePaths, $outputPath, $options['page_size'], $options['orientation'])) {
            return ['output_path' => $outputPath, 'output_name' => 'images.pdf'];
        }
        return [];
    }
}
