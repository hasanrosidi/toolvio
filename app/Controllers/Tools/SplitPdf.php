<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class SplitPdf extends BaseTool
{
    protected function getToolSlug(): string { return 'split-pdf'; }

    protected function getOptionsView(): string
    {
        return '<div class="mb-3">
            <label class="form-label">Split Mode</label>
            <select name="mode" class="form-select">
                <option value="all">Split into individual pages</option>
                <option value="range">Extract page range</option>
            </select>
        </div>
        <div class="mb-3" id="rangeInput" style="display:none;">
            <label class="form-label">Page Range (e.g. 1-3, 5, 7-10)</label>
            <input type="text" name="ranges" class="form-control" placeholder="1-3, 5, 7-10">
        </div>
        <script>
        document.querySelector(\'[name="mode"]\').addEventListener(\'change\', function() {
            document.getElementById(\'rangeInput\').style.display = this.value === \'range\' ? \'block\' : \'none\';
        });
        </script>';
    }

    protected function getProcessOptions(): array
    {
        return [
            'mode'   => $this->request->getPost('mode') ?? 'all',
            'ranges' => $this->request->getPost('ranges') ?? '',
        ];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        $pdf = new PdfProcessor();
        $tmpMgr = new \App\Libraries\TemporaryFileManager();
        $outputDir = $tmpMgr->getOutputDir($jobId);
        $inputPath = $inputFiles[0]['storage_path'];
        $mode = $options['mode'] ?? 'all';
        $ranges = $options['ranges'] ?? '';

        $outputFiles = $pdf->split($inputPath, $outputDir, $mode, $ranges);

        if (count($outputFiles) === 1) {
            return ['output_path' => $outputFiles[0], 'output_name' => 'split_result.pdf'];
        }

        if (count($outputFiles) > 1) {
            // Create ZIP archive
            $zipPath = $outputDir . '/split_pages.zip';
            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE) === true) {
                foreach ($outputFiles as $file) {
                    $zip->addFile($file, basename($file));
                }
                $zip->close();
                return ['output_path' => $zipPath, 'output_name' => 'split_pages.zip'];
            }
        }
        return [];
    }
}
