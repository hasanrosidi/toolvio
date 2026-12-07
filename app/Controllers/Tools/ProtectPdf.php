<?php

namespace App\Controllers\Tools;

use App\Libraries\PdfProcessor;

class ProtectPdf extends BaseTool
{
    protected function getToolSlug(): string { return 'protect-pdf'; }

    protected function getOptionsView(): string
    {
        return '
        <div class="row g-3">
            <div class="col-md-6">
                <label for="pdf_password" class="form-label text-white">Set Password *</label>
                <input type="password" class="form-control" id="pdf_password" name="pdf_password" placeholder="Enter password" required>
            </div>
            <div class="col-md-6">
                <label for="pdf_password_confirm" class="form-label text-white">Confirm Password *</label>
                <input type="password" class="form-control" id="pdf_password_confirm" name="pdf_password_confirm" placeholder="Confirm password" required>
            </div>
        </div>
        <p class="text-muted small mt-2 mb-0"><i class="bi bi-shield-lock me-1"></i>Your document will be encrypted using strong AES-256 bit security standard.</p>';
    }

    protected function getProcessOptions(): array
    {
        $pass = trim((string) $this->request->getPost('pdf_password'));
        $confirm = trim((string) $this->request->getPost('pdf_password_confirm'));

        if (empty($pass)) {
            throw new \RuntimeException('Please enter a password to protect your PDF.');
        }

        if ($pass !== $confirm) {
            throw new \RuntimeException('Password confirmation does not match.');
        }

        return ['password' => $pass];
    }

    protected function processFiles(int $jobId, array $inputFiles, array $options): array
    {
        if (empty($inputFiles)) return [];

        $password = $options['password'] ?? '';
        if (empty($password)) return [];

        $pdf = new PdfProcessor();
        $outputDir = (new \App\Libraries\TemporaryFileManager())->getOutputDir($jobId);

        $inputFile = $inputFiles[0];
        $outputName = pathinfo($inputFile['original_name'], PATHINFO_FILENAME) . '_protected.pdf';
        $outputPath = $outputDir . '/' . pathinfo($inputFile['stored_name'], PATHINFO_FILENAME) . '_protected.pdf';

        if ($pdf->protectPdf($inputFile['storage_path'], $outputPath, $password)) {
            return [
                'output_path' => $outputPath,
                'output_name' => $outputName,
            ];
        }

        return [];
    }
}
