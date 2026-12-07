<?php
 
namespace App\Controllers\Tools;
 
use App\Libraries\ImageProcessor;
 
class RemoveBackground extends BaseTool
{
    protected function getToolSlug(): string { return 'remove-background'; }
 
    public function index()
    {
        $toolModel = new \App\Models\ToolModel();
        $tool = $toolModel->getBySlug($this->getToolSlug());
        if (!$tool) {
            return redirect()->to(base_url('tools'));
        }
 
        // Generate captcha answer
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        session()->set('captcha_answer_' . $this->getToolSlug(), $num1 + $num2);
 
        // Analytics Event: tool_opened
        (new \App\Libraries\AnalyticsTracker())->recordEvent('tool_opened', [
            'tool_slug' => $this->getToolSlug(),
            'page_type' => 'tool',
        ], $this->request);
 
        return view('tools/remove_background', [
            'tool' => $tool,
            'captcha_question' => "{$num1} + {$num2}",
            'meta_title' => $tool['meta_title'] ?? 'Remove Image Background Online Free',
            'meta_description' => $tool['meta_description'] ?? 'Remove photo backgrounds automatically and save transparent PNG files.',
            'tool_options_view' => $this->getOptionsView(),
        ]);
    }
 
    protected function getOptionsView(): string
    {
        return ''; // No options needed on frontend forms for this tool
    }
 
    protected function getProcessOptions(): array
    {
        return [];
    }
 
    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];
 
        $inputFile = $inputFiles[0];
        $inputPath = $inputFile['storage_path'];
        
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '_nobg.png';
        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '_nobg.png';
 
        // Determine python executable path based on OS
        $pythonBin = 'python'; // Default for Windows
        if (DIRECTORY_SEPARATOR === '/') {
            // Linux/Unix VPS environment
            $pythonBin = '/usr/bin/python3';
            if (file_exists('/var/www/v-env/bin/python')) {
                $pythonBin = '/var/www/v-env/bin/python';
            }
        }
 
        $scriptPath = APPPATH . 'ThirdParty/scripts/remove_bg_ai.py';
 
        $cmd = sprintf(
            '%s %s --input %s --output %s 2>&1',
            escapeshellcmd($pythonBin),
            escapeshellarg($scriptPath),
            escapeshellarg($inputPath),
            escapeshellarg($outputPath)
        );
 
        $output = [];
        $returnCode = -1;
        
        // Execute python background remover script
        exec($cmd, $output, $returnCode);
 
        if ($returnCode === 0 && file_exists($outputPath)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }
        
        // Log error if execution failed
        log_message('error', 'RemoveBackground Script Failed: Cmd=' . $cmd . ', Code=' . $returnCode . ', Output=' . implode("\n", $output));
 
        return [];
    }
}
