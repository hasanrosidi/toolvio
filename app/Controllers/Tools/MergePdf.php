<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class MergePdf extends BaseTool
{
    protected function getToolSlug(): string { return 'merge-pdf'; }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        $pdf = new PdfProcessor();
        $inputPaths = array_column($inputFiles, 'storage_path');
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $outputPath = $outputDir . '/merged.pdf';

        if ($pdf->merge($inputPaths, $outputPath)) {
            return ['output_path' => $outputPath, 'output_name' => 'merged.pdf'];
        }
        return [];
    }
}
