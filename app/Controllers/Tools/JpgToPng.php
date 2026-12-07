<?php

namespace App\Controllers\Tools;

use App\Libraries\ImageProcessor;

class JpgToPng extends BaseTool
{
    protected function getToolSlug(): string { return 'jpg-to-png'; }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        $img = new ImageProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $outputFiles = [];

        foreach ($inputFiles as $file) {
            $outName = pathinfo($file['original_name'], PATHINFO_FILENAME) . '.png';
            $outPath = $outputDir . '/' . $outName;
            if ($img->jpgToPng($file['storage_path'], $outPath)) {
                $outputFiles[] = ['path' => $outPath, 'name' => $outName];
            }
        }

        if (empty($outputFiles)) return [];

        if (count($outputFiles) === 1) {
            return ['output_path' => $outputFiles[0]['path'], 'output_name' => $outputFiles[0]['name']];
        }

        $zipPath = $outputDir . '/converted_png.zip';
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) === true) {
            foreach ($outputFiles as $file) {
                $zip->addFile($file['path'], $file['name']);
            }
            $zip->close();
            return ['output_path' => $zipPath, 'output_name' => 'converted_png.zip'];
        }
        return [];
    }
}
