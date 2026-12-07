<?php

namespace App\Controllers\Tools;

use App\Libraries\ImageProcessor;

class PngToJpg extends BaseTool
{
    protected function getToolSlug(): string { return 'png-to-jpg'; }

    protected function getOptionsView(): string
    {
        return '<div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Background Color (for transparent areas)</label>
                <input type="color" name="bg_color" class="form-control form-control-color" value="#FFFFFF" style="height:38px;">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Quality</label>
                <select name="quality" class="form-select">
                    <option value="95">Best (95%)</option>
                    <option value="85" selected>High (85%)</option>
                    <option value="75">Medium (75%)</option>
                </select>
            </div>
        </div>';
    }

    protected function getProcessOptions(): array
    {
        $bgColor = $this->request->getPost('bg_color') ?? '#FFFFFF';
        $bgColor = ltrim($bgColor, '#');
        return [
            'bg_color' => $bgColor,
            'quality'  => (int) ($this->request->getPost('quality') ?? 85),
        ];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        $img = new ImageProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $outputFiles = [];

        foreach ($inputFiles as $file) {
            $outName = pathinfo($file['original_name'], PATHINFO_FILENAME) . '.jpg';
            $outPath = $outputDir . '/' . $outName;
            if ($img->pngToJpg($file['storage_path'], $outPath, $options['quality'], $options['bg_color'])) {
                $outputFiles[] = ['path' => $outPath, 'name' => $outName];
            }
        }

        if (empty($outputFiles)) return [];

        if (count($outputFiles) === 1) {
            return ['output_path' => $outputFiles[0]['path'], 'output_name' => $outputFiles[0]['name']];
        }

        $zipPath = $outputDir . '/converted_jpg.zip';
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) === true) {
            foreach ($outputFiles as $file) {
                $zip->addFile($file['path'], $file['name']);
            }
            $zip->close();
            return ['output_path' => $zipPath, 'output_name' => 'converted_jpg.zip'];
        }
        return [];
    }
}
