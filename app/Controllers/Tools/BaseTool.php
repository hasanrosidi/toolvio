<?php

namespace App\Controllers\Tools;

use App\Controllers\BaseController;
use App\Models\ToolModel;
use App\Libraries\FileValidator;
use App\Libraries\JobManager;

/**
 * Base class for all tool controllers
 */
abstract class BaseTool extends BaseController
{
    protected ToolModel $toolModel;
    protected FileValidator $fileValidator;
    protected JobManager $jobManager;
    protected ?array $tool = null;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->toolModel     = new ToolModel();
        $this->fileValidator  = new FileValidator();
        $this->jobManager    = new JobManager();
    }

    /**
     * Get the tool slug — must be overridden by subclass
     */
    abstract protected function getToolSlug(): string;

    /**
     * Process the uploaded files — must be overridden by subclass
     */
    abstract protected function processFiles(int $jobId, array $inputFiles, array $options): array;

    /**
     * Display the tool page
     */
    public function index()
    {
        $this->tool = $this->toolModel->getBySlug($this->getToolSlug());

        if (!$this->tool) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Generate Math Captcha
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        session()->set('captcha_answer_' . $this->getToolSlug(), $num1 + $num2);

        $relatedTools = $this->toolModel->getRelated(
            $this->tool['category_id'],
            $this->tool['id'],
            6
        );

        $data = [
            'tool'              => $this->tool,
            'related_tools'     => $relatedTools,
            'meta_title'        => $this->tool['meta_title'] ?? $this->tool['name'],
            'meta_description'  => $this->tool['meta_description'] ?? $this->tool['short_description'],
            'breadcrumb'        => $this->getBreadcrumb(),
            'tool_options_view' => $this->getOptionsView(),
            'captcha_question'  => "{$num1} + {$num2}",
        ];

        // Analytics Event: tool_opened
        (new \App\Libraries\AnalyticsTracker())->recordEvent('tool_opened', [
            'tool_slug' => $this->getToolSlug(),
            'page_type' => 'tool',
        ], $this->request);

        return view('tools/tool_page', $data);
    }

    /**
     * Handle file processing POST request
     */
    public function process()
    {
        $startTime = microtime(true);
        $tracker   = new \App\Libraries\AnalyticsTracker();

        // Validate AJAX request
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request.']);
        }

        $this->tool = $this->toolModel->getBySlug($this->getToolSlug());
        if (!$this->tool) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tool not found.']);
        }

        // Verify Captcha
        $userCaptcha     = (int) $this->request->getPost('captcha');
        $expectedCaptcha = (int) session()->get('captcha_answer_' . $this->getToolSlug());
 
        // Always generate a new captcha question/answer for the next request to prevent reuse
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        session()->set('captcha_answer_' . $this->getToolSlug(), $num1 + $num2);
        $newCaptcha = "{$num1} + {$num2}";

        if (empty($expectedCaptcha) || $userCaptcha !== $expectedCaptcha) {
            $tracker->recordEvent('upload_rejected', ['tool_slug' => $this->tool['slug'], 'metadata' => ['error_code' => 'CAPTCHA_FAILED']], $this->request);
            return $this->response->setJSON([
                'success'   => false,
                'message'   => 'Security check failed: Incorrect captcha answer. Please try again.',
                'csrf_hash' => csrf_hash(),
                'new_captcha' => $newCaptcha,
            ]);
        }

        // Check queue capacity
        if (!$this->jobManager->canAcceptJob()) {
            $tracker->recordEvent('upload_rejected', ['tool_slug' => $this->tool['slug'], 'metadata' => ['error_code' => 'QUEUE_FULL']], $this->request);
            return $this->response->setJSON([
                'success' => false,
                'message' => 'The server is currently busy. Please try again shortly.',
                'csrf_hash' => csrf_hash(),
                'new_captcha' => $newCaptcha,
            ]);
        }

        // Get uploaded files
        $files = $this->request->getFiles();
        $uploadedFiles = $files['files'] ?? [];

        if (empty($uploadedFiles)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No files uploaded.',
                'csrf_hash' => csrf_hash(),
                'new_captcha' => $newCaptcha,
            ]);
        }

        // Ensure it's an array (single file upload)
        if (!is_array($uploadedFiles)) {
            $uploadedFiles = [$uploadedFiles];
        }

        // Validate files
        $validationErrors = $this->fileValidator->validateMultiple($uploadedFiles, [
            'max_files'          => $this->tool['max_files'],
            'max_file_size_mb'   => $this->tool['max_file_size_mb'],
            'allowed_extensions' => $this->tool['allowed_extensions'],
        ]);

        if (!empty($validationErrors)) {
            $tracker->recordEvent('upload_rejected', ['tool_slug' => $this->tool['slug'], 'metadata' => ['error_code' => 'VALIDATION_FAILED']], $this->request);
            return $this->response->setJSON([
                'success' => false,
                'message' => implode(' ', $validationErrors),
                'csrf_hash' => csrf_hash(),
                'new_captcha' => $newCaptcha,
            ]);
        }

        try {
            $tracker->recordEvent('upload_completed', ['tool_slug' => $this->tool['slug']], $this->request);
            $tracker->recordEvent('conversion_started', ['tool_slug' => $this->tool['slug']], $this->request);

            // Get options from form
            $options = $this->getProcessOptions();

            // Create job
            $job = $this->jobManager->createJob(
                $this->tool['slug'],
                $this->tool['id'],
                $options
            );

            // Register input files
            $inputFiles = [];
            foreach ($uploadedFiles as $order => $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $this->jobManager->registerInputFile($job['id'], $file, $order);
                }
            }

            // Mark as processing
            $this->jobManager->markProcessing($job['id']);

            // Get input files from DB
            $fileModel = new \App\Models\ConversionFileModel();
            $inputFiles = $fileModel->getByJobAndRole($job['id'], 'input');

            // Process
            $result = $this->processFiles($job['id'], $inputFiles, $options);

            if (empty($result) || !isset($result['output_path'])) {
                $this->jobManager->markFailed($job['id'], 'PROCESS_ERROR', 'Processing failed to produce output.');
                $tracker->recordEvent('conversion_failed', ['tool_slug' => $this->tool['slug'], 'metadata' => ['error_code' => 'PROCESS_ERROR']], $this->request);

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Processing failed. Please try again.',
                    'csrf_hash' => csrf_hash(),
                    'new_captcha' => $newCaptcha,
                ]);
            }

            // Register output file
            $outputSize = file_exists($result['output_path']) ? filesize($result['output_path']) : 0;
            $this->jobManager->registerOutputFile(
                $job['id'],
                $result['output_path'],
                $result['output_name'] ?? 'result',
                0
            );

            // Mark completed
            $downloadToken = $this->jobManager->markCompleted($job['id'], 1, $outputSize);

            $processingMs = (int) round((microtime(true) - $startTime) * 1000);
            $tracker->recordEvent('conversion_completed', [
                'tool_slug' => $this->tool['slug'],
                'metadata'  => [
                    'input_file_count'   => count($uploadedFiles),
                    'output_file_count'  => 1,
                    'total_output_bytes' => $outputSize,
                    'processing_time_ms' => $processingMs,
                ]
            ], $this->request);

            return $this->response->setJSON([
                'success'         => true,
                'message'         => 'Processing complete!',
                'download_url'    => base_url('download/' . $downloadToken),
                'filename'        => $result['output_name'] ?? 'result',
                'extracted_files' => $result['extracted_files'] ?? [],
                'download_token'  => $downloadToken,
                'csrf_hash'       => csrf_hash(),
                'new_captcha'     => $newCaptcha,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Tool processing error: ' . $e->getMessage());

            if (isset($job['id'])) {
                $this->jobManager->markFailed($job['id'], 'EXCEPTION', $e->getMessage());
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred during processing. Please try again.',
                'csrf_hash' => csrf_hash(),
                'new_captcha' => $newCaptcha,
            ]);
        }
    }

    /**
     * Get breadcrumb for this tool
     */
    protected function getBreadcrumb(): array
    {
        return [
            ['title' => 'Tools', 'url' => base_url('tools')],
            ['title' => $this->tool['name'], 'active' => true],
        ];
    }

    /**
     * Get tool-specific options view HTML — can be overridden
     */
    protected function getOptionsView(): string
    {
        return '';
    }

    /**
     * Get process options from request — can be overridden
     */
    protected function getProcessOptions(): array
    {
        return [];
    }
}
