<?php
 
namespace App\Controllers\Tools;
 
use App\Libraries\ImageProcessor;
 
class InstagramPhotoCropper extends BaseTool
{
    protected function getToolSlug(): string { return 'instagram-photo-cropper'; }
 
    protected function getOptionsView(): string
    {
        return '
        <div class="row g-3">
            <div class="col-md-6">
                <label for="crop_preset" class="form-label text-white">Instagram Crop Preset</label>
                <select class="form-select" id="crop_preset" name="crop_preset">
                    <option value="square" selected>Instagram Feed Square (1:1)</option>
                    <option value="insta_portrait">Instagram Feed Portrait (4:5)</option>
                    <option value="insta_story">Instagram Story / Reels (9:16)</option>
                    <option value="insta_landscape">Instagram Landscape (16:9)</option>
                </select>
            </div>
        </div>
        <p class="text-muted small mt-2 mb-0"><i class="bi bi-instagram me-1 text-danger"></i>Crop and resize your photos to the perfect Instagram dimensions automatically.</p>';
    }
 
    protected function getProcessOptions(): array
    {
        $preset = (string) ($this->request->getPost('crop_preset') ?? 'square');
        return ['preset' => $preset];
    }
 
    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];
 
        $preset = $options['preset'] ?? 'square';
        $inputFile = $inputFiles[0];
 
        $imageInfo = getimagesize($inputFile['storage_path']);
        if (!$imageInfo) return [];
 
        $origW = $imageInfo[0];
        $origH = $imageInfo[1];
 
        // Compute crop rectangle centered based on Instagram aspect ratio presets
        if ($preset === 'square') {
            $cropW = $cropH = min($origW, $origH);
            $cropX = (int) round(($origW - $cropW) / 2);
            $cropY = (int) round(($origH - $cropH) / 2);
        } elseif ($preset === 'insta_portrait') {
            // 4:5 ratio
            $cropW = $origW;
            $cropH = (int) round($origW * (5 / 4));
            if ($cropH > $origH) {
                $cropH = $origH;
                $cropW = (int) round($origH * (4 / 5));
            }
            $cropX = (int) round(($origW - $cropW) / 2);
            $cropY = (int) round(($origH - $cropH) / 2);
        } elseif ($preset === 'insta_story') {
            // 9:16 ratio
            $cropW = $origW;
            $cropH = (int) round($origW * (16 / 9));
            if ($cropH > $origH) {
                $cropH = $origH;
                $cropW = (int) round($origH * (9 / 16));
            }
            $cropX = (int) round(($origW - $cropW) / 2);
            $cropY = (int) round(($origH - $cropH) / 2);
        } elseif ($preset === 'insta_landscape') {
            // 16:9 ratio
            $cropW = $origW;
            $cropH = (int) round($origW * (9 / 16));
            if ($cropH > $origH) {
                $cropH = $origH;
                $cropW = (int) round($origH * (16 / 9));
            }
            $cropX = (int) round(($origW - $cropW) / 2);
            $cropY = (int) round(($origH - $cropH) / 2);
        } else {
            // Fallback to square
            $cropW = $cropH = min($origW, $origH);
            $cropX = (int) round(($origW - $cropW) / 2);
            $cropY = (int) round(($origH - $cropH) / 2);
        }
 
        $imageProc = new ImageProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
 
        $ext = strtolower(pathinfo($inputFile['original_name'], PATHINFO_EXTENSION));
        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '_instagram.' . $ext;
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '_instagram.' . $ext;
 
        if ($imageProc->crop($inputFile['storage_path'], $outputPath, $cropX, $cropY, $cropW, $cropH)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }
 
        return [];
    }
}
