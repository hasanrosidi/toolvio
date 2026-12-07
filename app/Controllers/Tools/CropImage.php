<?php
 
namespace App\Controllers\Tools;
 
use App\Libraries\ImageProcessor;
 
class CropImage extends BaseTool
{
    protected function getToolSlug(): string { return 'crop-image'; }
 
    protected function getOptionsView(): string
    {
        return '
        <input type="hidden" name="crop_type" value="custom">
        <input type="hidden" id="crop_x" name="crop_x" value="0">
        <input type="hidden" id="crop_y" name="crop_y" value="0">
        <input type="hidden" id="crop_w" name="crop_w" value="0">
        <input type="hidden" id="crop_h" name="crop_h" value="0">

        <!-- Cropper JS and CSS CDN -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

        <div class="crop-container mb-3" style="display: none;" id="cropperSection">
            <label class="form-label text-white d-block mb-3">Adjust Cropping Area</label>
            <div class="row g-4">
                <!-- Visual Cropper Preview -->
                <div class="col-md-8">
                    <div style="background: #161829; border: 1px solid rgba(255,255,255,0.08); border-radius: var(--radius-lg); padding: 10px; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 350px;">
                        <img id="cropperImage" style="max-width: 100%; max-height: 400px; display: block;">
                    </div>
                </div>
                
                <!-- Cropper Controls / Outputs -->
                <div class="col-md-4">
                    <div class="card border-0 p-3 h-100" style="background: var(--bg-card); border: 1px solid var(--border-color) !important; border-radius: var(--radius-lg);">
                        <h6 class="text-white border-bottom pb-2 mb-3"><i class="bi bi-crop me-2" style="color:var(--primary);"></i>Crop Options</h6>
                        
                        <div class="mb-3">
                            <label class="form-label text-muted small">Aspect Ratio</label>
                            <select class="form-select" id="aspectRatioPreset" style="background: var(--bg-surface); color: var(--text-primary); border-color: rgba(255,255,255,0.1) !important;">
                                <option value="free" selected>Free Crop (No Ratio)</option>
                                <option value="1">Square (1:1)</option>
                                <option value="1.333333333">Standard Photo (4:3)</option>
                                <option value="1.777777778">Widescreen (16:9)</option>
                                <option value="0.8">Instagram Portrait (4:5)</option>
                            </select>
                        </div>
                        
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label text-muted small mb-1">Width (px)</label>
                                <input type="number" class="form-control text-center" id="cropWidthVal" style="background: var(--bg-surface); color: var(--text-primary); border-color: rgba(255,255,255,0.1) !important; font-weight: 600;">
                            </div>
                            <div class="col-6">
                                <label class="form-label text-muted small mb-1">Height (px)</label>
                                <input type="number" class="form-control text-center" id="cropHeightVal" style="background: var(--bg-surface); color: var(--text-primary); border-color: rgba(255,255,255,0.1) !important; font-weight: 600;">
                            </div>
                        </div>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label text-muted small mb-1">Position X (px)</label>
                                <input type="number" class="form-control text-center" id="cropXVal" style="background: var(--bg-surface); color: var(--text-primary); border-color: rgba(255,255,255,0.1) !important; font-weight: 600;">
                            </div>
                            <div class="col-6">
                                <label class="form-label text-muted small mb-1">Position Y (px)</label>
                                <input type="number" class="form-control text-center" id="cropYVal" style="background: var(--bg-surface); color: var(--text-primary); border-color: rgba(255,255,255,0.1) !important; font-weight: 600;">
                            </div>
                        </div>
                        
                        <div class="alert alert-info py-2 px-3 mb-0" style="background: rgba(108, 99, 255, 0.1); border: 1px solid rgba(108, 99, 255, 0.2); color: var(--primary-light); font-size: 0.78rem;">
                            <i class="bi bi-info-circle me-1"></i>Drag the corners of the box to adjust, or type numeric values manually.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
        (function() {
            var cropper = null;
            var cropperImage = document.getElementById(\'cropperImage\');
            var cropperSection = document.getElementById(\'cropperSection\');
            var inputX = document.getElementById(\'crop_x\');
            var inputY = document.getElementById(\'crop_y\');
            var inputW = document.getElementById(\'crop_w\');
            var inputH = document.getElementById(\'crop_h\');
            
            var valX = document.getElementById(\'cropXVal\');
            var valY = document.getElementById(\'cropYVal\');
            var valW = document.getElementById(\'cropWidthVal\');
            var valH = document.getElementById(\'cropHeightVal\');
            
            var ratioPreset = document.getElementById(\'aspectRatioPreset\');
            var isUpdating = false;

            // Hook on file selection from tools.js
            window.onFileSelected = function(files) {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }

                if (files.length === 0) {
                    cropperSection.style.display = \'none\';
                    return;
                }

                var file = files[0];
                if (!file.type.match(\'image.*\')) {
                    cropperSection.style.display = \'none\';
                    return;
                }

                var reader = new FileReader();
                reader.onload = function(e) {
                    cropperImage.src = e.target.result;
                    cropperSection.style.display = \'block\';
                    
                    // Delay initialization slightly to allow image rendering
                    setTimeout(initCropper, 150);
                };
                reader.readAsDataURL(file);
            };

            function initCropper() {
                if (cropper) cropper.destroy();

                var initialRatio = ratioPreset.value === \'free\' ? NaN : parseFloat(ratioPreset.value);

                cropper = new Cropper(cropperImage, {
                    aspectRatio: initialRatio,
                    viewMode: 1,
                    autoCropArea: 0.8,
                    responsive: true,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleDragModeOnDblclick: false,
                    ready: function() {
                        updateInputs();
                    },
                    crop: function(event) {
                        if (isUpdating) return;
                        
                        var data = cropper.getData(true); // integer coordinates
                        
                        inputX.value = data.x;
                        inputY.value = data.y;
                        inputW.value = data.width;
                        inputH.value = data.height;
                        
                        valX.value = data.x;
                        valY.value = data.y;
                        valW.value = data.width;
                        valH.value = data.height;
                    }
                });
            }

            function updateInputs() {
                if (!cropper) return;
                var data = cropper.getData(true);
                valX.value = data.x;
                valY.value = data.y;
                valW.value = data.width;
                valH.value = data.height;
                
                inputX.value = data.x;
                inputY.value = data.y;
                inputW.value = data.width;
                inputH.value = data.height;
            }

            // Aspect ratio preset change listener
            ratioPreset.addEventListener(\'change\', function() {
                if (!cropper) return;
                var newRatio = ratioPreset.value === \'free\' ? NaN : parseFloat(ratioPreset.value);
                cropper.setAspectRatio(newRatio);
            });

            // Manual inputs change event handler
            function handleManualChange() {
                if (!cropper) return;
                isUpdating = true;
                
                var x = parseInt(valX.value) || 0;
                var y = parseInt(valY.value) || 0;
                var w = parseInt(valW.value) || 100;
                var h = parseInt(valH.value) || 100;
                
                cropper.setData({
                    x: x,
                    y: y,
                    width: w,
                    height: h
                });
                
                inputX.value = x;
                inputY.value = y;
                inputW.value = w;
                inputH.value = h;
                
                isUpdating = false;
            }

            [valX, valY, valW, valH].forEach(function(el) {
                el.addEventListener(\'change\', handleManualChange);
                el.addEventListener(\'keyup\', function(e) {
                    if (e.key === \'Enter\') handleManualChange();
                });
            });
        })();
        </script>';
    }
 
    protected function getProcessOptions(): array
    {
        $cropType = (string) ($this->request->getPost('crop_type') ?? 'preset');
        
        return [
            'crop_type' => $cropType,
            'preset'    => (string) ($this->request->getPost('crop_preset') ?? 'square'),
            'x'         => $this->request->getPost('crop_x') !== null ? (int) $this->request->getPost('crop_x') : null,
            'y'         => $this->request->getPost('crop_y') !== null ? (int) $this->request->getPost('crop_y') : null,
            'w'         => $this->request->getPost('crop_w') !== null ? (int) $this->request->getPost('crop_w') : null,
            'h'         => $this->request->getPost('crop_h') !== null ? (int) $this->request->getPost('crop_h') : null,
        ];
    }
 
    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];
 
        $inputFile = $inputFiles[0];
 
        $imageInfo = getimagesize($inputFile['storage_path']);
        if (!$imageInfo) return [];
 
        $origW = $imageInfo[0];
        $origH = $imageInfo[1];
 
        $cropType = $options['crop_type'] ?? 'preset';
        
        if ($cropType === 'custom' && $options['w'] !== null && $options['h'] !== null) {
            $cropX = max(0, min($origW, (int) $options['x']));
            $cropY = max(0, min($origH, (int) $options['y']));
            $cropW = max(1, min($origW - $cropX, (int) $options['w']));
            $cropH = max(1, min($origH - $cropY, (int) $options['h']));
        } else {
            $preset = $options['preset'] ?? 'square';
            if ($preset === 'square') {
                $cropW = $cropH = min($origW, $origH);
                $cropX = (int) round(($origW - $cropW) / 2);
                $cropY = (int) round(($origH - $cropH) / 2);
            } elseif ($preset === '16_9') {
                $cropW = $origW;
                $cropH = (int) round($origW * (9 / 16));
                if ($cropH > $origH) {
                    $cropH = $origH;
                    $cropW = (int) round($origH * (16 / 9));
                }
                $cropX = (int) round(($origW - $cropW) / 2);
                $cropY = (int) round(($origH - $cropH) / 2);
            } else { // 4_3
                $cropW = $origW;
                $cropH = (int) round($origW * (3 / 4));
                if ($cropH > $origH) {
                    $cropH = $origH;
                    $cropW = (int) round($origH * (4 / 3));
                }
                $cropX = (int) round(($origW - $cropW) / 2);
                $cropY = (int) round(($origH - $cropH) / 2);
            }
        }
 
        $imageProc = new ImageProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
 
        $ext = strtolower(pathinfo($inputFile['original_name'], PATHINFO_EXTENSION));
        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '_cropped.' . $ext;
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '_cropped.' . $ext;
 
        if ($imageProc->crop($inputFile['storage_path'], $outputPath, $cropX, $cropY, $cropW, $cropH)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }
 
        return [];
    }
}
