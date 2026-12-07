<?php
 
namespace App\Controllers\Tools;
 
use App\Libraries\ImageProcessor;
 
class Instagram39Box extends BaseTool
{
    protected function getToolSlug(): string { return 'instagram-3-9-box'; }
 
    protected function getOptionsView(): string
    {
        return '
        <div class="row g-3">
            <div class="col-md-6">
                <label for="grid_preset" class="form-label text-white">Grid Type (Grid Split)</label>
                <select class="form-select" id="grid_preset" name="grid_preset">
                    <option value="3_box_square" selected>3 Box (1x3 Row) - Square (1:1 per box)</option>
                    <option value="3_box_portrait">3 Box (1x3 Row) - Portrait (4:5 per box)</option>
                    <option value="9_box_square">9 Box (3x3 Grid) - Square (1:1 per box)</option>
                    <option value="9_box_portrait">9 Box (3x3 Grid) - Portrait (4:5 per box)</option>
                </select>
            </div>
        </div>
        <p class="text-muted small mt-2 mb-0"><i class="bi bi-instagram me-1 text-danger"></i>Divide a single image into multiple tiles to create a beautiful connected grid puzzle on your Instagram profile.</p>';
    }
 
    protected function getProcessOptions(): array
    {
        $preset = (string) ($this->request->getPost('grid_preset') ?? '3_box_square');
        return ['preset' => $preset];
    }
 
    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];
 
        $preset = $options['preset'] ?? '3_box_square';
        $inputFile = $inputFiles[0];
 
        $imageInfo = getimagesize($inputFile['storage_path']);
        if (!$imageInfo) return [];
 
        $origW = $imageInfo[0];
        $origH = $imageInfo[1];
 
        // 1. Calculate aspect ratio of the entire crop region
        // R = Total Width / Total Height
        if ($preset === '3_box_square') {
            $ratio = 3.0; // 3 columns * 1.0 / 1 row * 1.0 = 3:1
            $rows = 1;
            $cols = 3;
        } elseif ($preset === '3_box_portrait') {
            $ratio = 2.4; // 3 columns * 4 / 1 row * 5 = 12/5 = 2.4:1
            $rows = 1;
            $cols = 3;
        } elseif ($preset === '9_box_square') {
            $ratio = 1.0; // 3 columns * 1.0 / 3 rows * 1.0 = 1:1
            $rows = 3;
            $cols = 3;
        } elseif ($preset === '9_box_portrait') {
            $ratio = 0.8; // 3 columns * 4 / 3 rows * 5 = 12/15 = 4/5 = 0.8:1
            $rows = 3;
            $cols = 3;
        } else {
            $ratio = 3.0;
            $rows = 1;
            $cols = 3;
        }
 
        // 2. Center crop bounds calculation
        if (($origW / $origH) > $ratio) {
            $cropH = $origH;
            $cropW = (int) round($origH * $ratio);
        } else {
            $cropW = $origW;
            $cropH = (int) round($origW / $ratio);
        }
 
        $cropX = (int) round(($origW - $cropW) / 2);
        $cropY = (int) round(($origH - $cropH) / 2);
 
        // 3. Sub-box dimensions
        $boxW = (int) round($cropW / $cols);
        $boxH = (int) round($cropH / $rows);
 
        $imageProc = new ImageProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $ext = strtolower(pathinfo($inputFile['original_name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $ext = 'jpg';
        }
 
        $croppedFiles = [];
        
        // Loop and crop sub-images
        if ($rows === 1) {
            // 3 boxes
            // Index 0: Col 2 (Right), Index 1: Col 1 (Middle), Index 2: Col 0 (Left)
            $boxLabels = [
                0 => ['col' => 2, 'name' => '1_right'],
                1 => ['col' => 1, 'name' => '2_middle'],
                2 => ['col' => 0, 'name' => '3_left']
            ];
 
            foreach ($boxLabels as $idx => $lbl) {
                $col = $lbl['col'];
                $x = $cropX + ($col * $boxW);
                $y = $cropY;
                
                $w = min($boxW, $origW - $x);
                $h = min($boxH, $origH - $y);
 
                $fileName = $lbl['name'] . '.' . $ext;
                $outputPath = $outputDir . '/' . $lbl['name'] . '_' . time() . '.' . $ext;
 
                if ($imageProc->crop($inputFile['storage_path'], $outputPath, $x, $y, $w, $h)) {
                    $croppedFiles[] = [
                        'path' => $outputPath,
                        'name' => $fileName
                    ];
                }
            }
        } else {
            // 9 boxes
            // Upload sequence (bottom-to-top, right-to-left):
            // 1. row 2, col 2 -> bottom_right
            // 2. row 2, col 1 -> bottom_middle
            // 3. row 2, col 0 -> bottom_left
            // 4. row 1, col 2 -> middle_right
            // 5. row 1, col 1 -> center
            // 6. row 1, col 0 -> middle_left
            // 7. row 0, col 2 -> top_right
            // 8. row 0, col 1 -> top_middle
            // 9. row 0, col 0 -> top_left
            $boxLabels = [
                ['row' => 2, 'col' => 2, 'name' => '1_bottom_right'],
                ['row' => 2, 'col' => 1, 'name' => '2_bottom_middle'],
                ['row' => 2, 'col' => 0, 'name' => '3_bottom_left'],
                ['row' => 1, 'col' => 2, 'name' => '4_middle_right'],
                ['row' => 1, 'col' => 1, 'name' => '5_center'],
                ['row' => 1, 'col' => 0, 'name' => '6_middle_left'],
                ['row' => 0, 'col' => 2, 'name' => '7_top_right'],
                ['row' => 0, 'col' => 1, 'name' => '8_top_middle'],
                ['row' => 0, 'col' => 0, 'name' => '9_top_left']
            ];
 
            foreach ($boxLabels as $lbl) {
                $row = $lbl['row'];
                $col = $lbl['col'];
                
                $x = $cropX + ($col * $boxW);
                $y = $cropY + ($row * $boxH);
                
                $w = min($boxW, $origW - $x);
                $h = min($boxH, $origH - $y);
 
                $fileName = $lbl['name'] . '.' . $ext;
                $outputPath = $outputDir . '/' . $lbl['name'] . '_' . time() . '.' . $ext;
 
                if ($imageProc->crop($inputFile['storage_path'], $outputPath, $x, $y, $w, $h)) {
                    $croppedFiles[] = [
                        'path' => $outputPath,
                        'name' => $fileName
                    ];
                }
            }
        }
 
        if (empty($croppedFiles)) return [];
 
        // 4. Create readme instructions file
        $readmePath = $outputDir . '/README.txt';
        $instructions = "INSTAGRAM GRID SPLIT UPLOAD INSTRUCTIONS\n";
        $instructions .= "========================================\n\n";
        $instructions .= "The images in this folder have been numbered (1 to " . count($croppedFiles) . ") in the exact sequence you need to upload them to Instagram.\n\n";
        $instructions .= "HOW TO UPLOAD:\n";
        $instructions .= "1. Open Instagram.\n";
        $instructions .= "2. Upload the file named starting with \"1_\" first.\n";
        $instructions .= "3. Next, upload the file starting with \"2_\", then \"3_\", and so on, in ascending order.\n";
        $instructions .= "4. Once all files are uploaded, your profile page will display the split images perfectly combined into a beautiful grid puzzle!\n\n";
        $instructions .= "Thank you for using Toolvio!\n";
        file_put_contents($readmePath, $instructions);
 
        // 5. Create ZIP Archive
        $zipPath = $outputDir . '/instagram_grid.zip';
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) === true) {
            // Add instructions
            $zip->addFile($readmePath, 'README.txt');
            
            // Add cropped tiles
            foreach ($croppedFiles as $cf) {
                $zip->addFile($cf['path'], $cf['name']);
            }
            $zip->close();
            
            // Clean up individual files so they don't consume storage after zip creation
            @unlink($readmePath);
            foreach ($croppedFiles as $cf) {
                @unlink($cf['path']);
            }
 
            return [
                'output_path' => $zipPath,
                'output_name' => 'instagram_grid.zip',
            ];
        }
 
        return [];
    }
}
