<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class PdfToJpg extends BaseTool
{
    protected function getToolSlug(): string { return 'pdf-to-jpg'; }

    protected function getOptionsView(): string
    {
        return '<div class="mb-3">
            <label class="form-label">Image Quality</label>
            <select name="quality" class="form-select">
                <option value="72">Low (72 DPI) — Smaller files</option>
                <option value="150" selected>Medium (150 DPI) — Balanced</option>
                <option value="300">High (300 DPI) — Best quality</option>
            </select>
        </div>';
    }

    protected function getProcessOptions(): array
    {
        return ['quality' => (int) ($this->request->getPost('quality') ?? 150)];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        $pdf = new PdfProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $dpi = $options['quality'] ?? 150;

        $outputFiles = $pdf->pdfToJpg($inputFiles[0]['storage_path'], $outputDir, $dpi);

        if (empty($outputFiles)) {
            return [];
        }

        if (count($outputFiles) === 1) {
            return ['output_path' => $outputFiles[0], 'output_name' => 'page_1.jpg'];
        }

        // Create ZIP
        $zipPath = $outputDir . '/pdf_pages.zip';
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) === true) {
            foreach ($outputFiles as $file) {
                $zip->addFile($file, basename($file));
            }
            $zip->close();
            return ['output_path' => $zipPath, 'output_name' => 'pdf_pages.zip'];
        }
        return [];
    }
}
