<?php

namespace App\Controllers\Tools;

use App\Libraries\ImageProcessor;

class ResizeImage extends BaseTool
{
    protected function getToolSlug(): string { return 'resize-image'; }

    protected function getOptionsView(): string
    {
        return '<div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Width (px)</label>
                <input type="number" name="width" class="form-control" placeholder="800" min="1" max="10000">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Height (px)</label>
                <input type="number" name="height" class="form-control" placeholder="600" min="1" max="10000">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Aspect Ratio</label>
                <select name="maintain_ratio" class="form-select">
                    <option value="1" selected>Maintain ratio</option>
                    <option value="0">Exact dimensions</option>
                </select>
            </div>
        </div>
        <div class="form-text" style="color: var(--text-muted);">Leave width or height empty to auto-calculate based on the other dimension.</div>';
    }

    protected function getProcessOptions(): array
    {
        return [
            'width'          => (int) ($this->request->getPost('width') ?? 0),
            'height'         => (int) ($this->request->getPost('height') ?? 0),
            'maintain_ratio' => (bool) ($this->request->getPost('maintain_ratio') ?? 1),
        ];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        $img = new ImageProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $outputFiles = [];

        foreach ($inputFiles as $file) {
            $ext = !empty($file['extension']) ? $file['extension'] : pathinfo($file['original_name'], PATHINFO_EXTENSION);
            if (empty($ext)) $ext = 'jpg';

            $outPath = $outputDir . '/resized_' . pathinfo($file['stored_name'], PATHINFO_FILENAME) . '.' . $ext;

            if ($img->resize($file['storage_path'], $outPath, $options['width'], $options['height'], $options['maintain_ratio'])) {
                $outputFiles[] = $outPath;
            }
        }

        if (empty($outputFiles)) return [];

        if (count($outputFiles) === 1) {
            return ['output_path' => $outputFiles[0], 'output_name' => 'resized_' . $inputFiles[0]['original_name']];
        }

        $zipPath = $outputDir . '/resized_images.zip';
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) === true) {
            foreach ($outputFiles as $i => $file) {
                $zip->addFile($file, 'resized_' . $inputFiles[$i]['original_name']);
            }
            $zip->close();
            return ['output_path' => $zipPath, 'output_name' => 'resized_images.zip'];
        }
        return [];
    }
}
