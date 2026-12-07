<?php

namespace App\Controllers\Tools;

use App\Libraries\ImageProcessor;

class RotateImage extends BaseTool
{
    protected function getToolSlug(): string { return 'rotate-image'; }

    protected function getOptionsView(): string
    {
        $optionsHtml = '';
        for ($i = 10; $i <= 350; $i += 10) {
            $selected = ($i === 90) ? 'selected' : '';
            $label = "{$i}° Clockwise";
            if ($i === 90) $label = "90° Clockwise (Right)";
            elseif ($i === 180) $label = "180° (Upside Down)";
            elseif ($i === 270) $label = "270° (Counter-Clockwise)";

            $optionsHtml .= "<option value=\"{$i}\" {$selected}>{$label}</option>";
        }

        return '
        <div class="row g-3">
            <div class="col-md-6">
                <label for="rotate_angle_select" class="form-label text-white">Rotation Angle Preset (per 10°)</label>
                <select class="form-select bg-dark text-white border-secondary" id="rotate_angle_select" onchange="document.getElementById(\'rotate_angle\').value=this.value; document.getElementById(\'rotate_slider\').value=this.value;">
                    ' . $optionsHtml . '
                </select>
            </div>
            <div class="col-md-6">
                <label for="rotate_angle" class="form-label text-white">Custom Angle (Degrees)</label>
                <div class="input-group">
                    <input type="number" class="form-control bg-dark text-white border-secondary" id="rotate_angle" name="rotate_angle" value="90" min="0" max="360" step="1" oninput="document.getElementById(\'rotate_slider\').value=this.value; document.getElementById(\'rotate_angle_select\').value=this.value;">
                    <span class="input-group-text bg-dark text-white border-secondary">° Deg</span>
                </div>
            </div>
            <div class="col-12 mt-2">
                <label class="form-label text-muted small mb-1">Fine-tune Slider (10° increments)</label>
                <input type="range" class="form-range" id="rotate_slider" min="0" max="360" step="10" value="90" oninput="document.getElementById(\'rotate_angle\').value=this.value; document.getElementById(\'rotate_angle_select\').value=this.value;">
            </div>
        </div>
        <p class="text-muted small mt-2 mb-0"><i class="bi bi-arrow-repeat me-1"></i>Rotate your JPG, PNG, or WebP photo by any angle from 0° to 360°.</p>';
    }

    protected function getProcessOptions(): array
    {
        $angle = (int) ($this->request->getPost('rotate_angle') ?? 90);
        return ['angle' => $angle];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];

        $angle = $options['angle'] ?? 90;
        $inputFile = $inputFiles[0];

        $imageProc = new ImageProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);

        $ext = strtolower(pathinfo($inputFile['original_name'], PATHINFO_EXTENSION));
        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '_rotated.' . $ext;
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '_rotated.' . $ext;

        if ($imageProc->rotate($inputFile['storage_path'], $outputPath, $angle)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }

        return [];
    }
}
