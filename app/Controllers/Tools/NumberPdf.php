<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class NumberPdf extends BaseTool
{
    protected function getToolSlug(): string { return 'number-pdf'; }

    protected function getOptionsView(): string
    {
        return '
        <div class="row g-3">
            <div class="col-md-6">
                <label for="number_position" class="form-label text-white">Page Number Position</label>
                <select class="form-select" id="number_position" name="number_position">
                    <option value="bottom_center" selected>Bottom Center</option>
                    <option value="bottom_right">Bottom Right</option>
                    <option value="top_right">Top Right</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="number_format" class="form-label text-white">Number Format</label>
                <select class="form-select" id="number_format" name="number_format">
                    <option value="page_x_of_y" selected>Page X of Y (e.g. Page 1 of 12)</option>
                    <option value="simple">Page Number Only (e.g. 1, 2, 3)</option>
                </select>
            </div>
        </div>
        <p class="text-muted small mt-2 mb-0"><i class="bi bi-hash me-1"></i>Add clear page numbering to your PDF document pages.</p>';
    }

    protected function getProcessOptions(): array
    {
        $position = (string) ($this->request->getPost('number_position') ?? 'bottom_center');
        $format   = (string) ($this->request->getPost('number_format') ?? 'page_x_of_y');

        return [
            'position' => $position,
            'format'   => $format,
        ];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];

        $position = $options['position'] ?? 'bottom_center';
        $format   = $options['format'] ?? 'page_x_of_y';

        $pdf = new PdfProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);

        $inputFile = $inputFiles[0];
        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '_numbered.pdf';
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '_numbered.pdf';

        if ($pdf->numberPdf($inputFile['storage_path'], $outputPath, $position, $format)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }

        return [];
    }
}
