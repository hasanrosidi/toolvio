<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class RotatePdf extends BaseTool
{
    protected function getToolSlug(): string { return 'rotate-pdf'; }

    protected function getOptionsView(): string
    {
        return '<div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Rotation Angle</label>
                <select name="angle" class="form-select">
                    <option value="90">90° Clockwise</option>
                    <option value="180">180°</option>
                    <option value="270">270° Clockwise (90° Counter-clockwise)</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Apply To</label>
                <select name="page_selection" class="form-select">
                    <option value="all">All Pages</option>
                    <option value="custom">Specific Pages</option>
                </select>
            </div>
        </div>
        <div class="mb-3" id="customPages" style="display:none;">
            <label class="form-label">Page Numbers (e.g. 1, 3, 5-7)</label>
            <input type="text" name="pages" class="form-control" placeholder="1, 3, 5-7">
        </div>
        <script>
        document.querySelector(\'[name="page_selection"]\').addEventListener(\'change\', function() {
            document.getElementById(\'customPages\').style.display = this.value === \'custom\' ? \'block\' : \'none\';
        });
        </script>';
    }

    protected function getProcessOptions(): array
    {
        return [
            'angle'          => (int) ($this->request->getPost('angle') ?? 90),
            'page_selection' => $this->request->getPost('page_selection') ?? 'all',
            'pages'          => $this->request->getPost('pages') ?? '',
        ];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        $pdf = new PdfProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $outputPath = $outputDir . '/rotated.pdf';
        $pageSelection = $options['page_selection'] === 'custom' ? $options['pages'] : 'all';

        if ($pdf->rotate($inputFiles[0]['storage_path'], $outputPath, $options['angle'], $pageSelection)) {
            return ['output_path' => $outputPath, 'output_name' => 'rotated.pdf'];
        }
        return [];
    }
}
