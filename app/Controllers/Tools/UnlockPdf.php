<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class UnlockPdf extends BaseTool
{
    protected function getToolSlug(): string { return 'unlock-pdf'; }

    protected function getOptionsView(): string
    {
        return '
        <div class="row g-3">
            <div class="col-md-6">
                <label for="pdf_password" class="form-label text-white">Enter Password (if password protected)</label>
                <input type="password" class="form-control" id="pdf_password" name="pdf_password" placeholder="Enter password (optional for restriction removal)">
            </div>
        </div>
        <p class="text-muted small mt-2 mb-0"><i class="bi bi-unlock me-1"></i>Remove password protection or print/edit restrictions from your PDF document.</p>';
    }

    protected function getProcessOptions(): array
    {
        $pass = trim((string) $this->request->getPost('pdf_password'));
        return ['password' => $pass];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];

        $password = $options['password'] ?? '';
        $pdf = new PdfProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);

        $inputFile = $inputFiles[0];
        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '_unlocked.pdf';
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '_unlocked.pdf';

        if ($pdf->unlockPdf($inputFile['storage_path'], $outputPath, $password)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }

        return [];
    }
}
