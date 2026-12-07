<?php

namespace App\Controllers\Tools;

use App\Libraries\ImageProcessor;

class CompressImage extends BaseTool
{
    protected function getToolSlug(): string { return 'compress-image'; }

    protected function getOptionsView(): string
    {
        return '<div class="mb-3">
            <label class="form-label">Compression Quality</label>
            <select name="quality" class="form-select">
                <option value="90">Low compression — Best quality (90%)</option>
                <option value="75" selected>Medium compression — Balanced (75%)</option>
                <option value="50">High compression — Smaller file (50%)</option>
                <option value="30">Maximum compression — Smallest file (30%)</option>
            </select>
        </div>';
    }

    protected function getProcessOptions(): array
    {
        return ['quality' => (int) ($this->request->getPost('quality') ?? 75)];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        $img = new ImageProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $quality = $options['quality'] ?? 75;
        $outputFiles = [];

        foreach ($inputFiles as $file) {
            $ext = !empty($file['extension']) ? $file['extension'] : pathinfo($file['original_name'], PATHINFO_EXTENSION);
            if (empty($ext)) $ext = 'jpg';

            $outPath = $outputDir . '/compressed_' . pathinfo($file['stored_name'], PATHINFO_FILENAME) . '.' . $ext;

            if ($img->compress($file['storage_path'], $outPath, $quality)) {
                $outputFiles[] = $outPath;
            }
        }

        if (empty($outputFiles)) return [];

        if (count($outputFiles) === 1) {
            return ['output_path' => $outputFiles[0], 'output_name' => 'compressed_' . $inputFiles[0]['original_name']];
        }

        // ZIP multiple
        $zipPath = $outputDir . '/compressed_images.zip';
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) === true) {
            foreach ($outputFiles as $i => $file) {
                $zip->addFile($file, 'compressed_' . $inputFiles[$i]['original_name']);
            }
            $zip->close();
            return ['output_path' => $zipPath, 'output_name' => 'compressed_images.zip'];
        }
        return [];
    }
}
