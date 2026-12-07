<?php

namespace App\Libraries;

/**
 * PDF Processor Library
 * Uses FPDI for merge/split/rotate/delete/extract operations
 * Uses TCPDF for JPG-to-PDF conversion
 * Uses GD/Imagick for PDF-to-JPG conversion
 */
class PdfProcessor
{
    /**
     * Merge multiple PDF files into one
     */
    public function merge(array $inputPaths, string $outputPath): bool
    {
        try {
            $pdf = new \setasign\Fpdi\Tcpdf\Fpdi();
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);

            foreach ($inputPaths as $filePath) {
                $pageCount = $pdf->setSourceFile($filePath);

                for ($i = 1; $i <= $pageCount; $i++) {
                    $tplIdx = $pdf->importPage($i);
                    $size = $pdf->getTemplateSize($tplIdx);

                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($tplIdx);
                }
            }

            $pdf->Output($outputPath, 'F');
            return file_exists($outputPath);
        } catch (\Exception $e) {
            log_message('error', 'PDF Merge Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Split PDF into individual pages or ranges
     * @param string $mode 'all' for individual pages, 'range' for page ranges
     * @param string $ranges e.g. "1-3,5,7-10"
     */
    public function split(string $inputPath, string $outputDir, string $mode = 'all', string $ranges = ''): array
    {
        $outputFiles = [];

        try {
            if ($mode === 'all') {
                // Split into individual pages
                $sourcePdf = new \setasign\Fpdi\Tcpdf\Fpdi();
                $sourcePdf->setPrintHeader(false);
                $sourcePdf->setPrintFooter(false);
                $totalPages = $sourcePdf->setSourceFile($inputPath);

                for ($i = 1; $i <= $totalPages; $i++) {
                    $pdf = new \setasign\Fpdi\Tcpdf\Fpdi();
                    $pdf->setPrintHeader(false);
                    $pdf->setPrintFooter(false);
                    $pdf->setSourceFile($inputPath);

                    $tplIdx = $pdf->importPage($i);
                    $size = $pdf->getTemplateSize($tplIdx);

                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($tplIdx);

                    $outPath = $outputDir . '/page_' . $i . '.pdf';
                    $pdf->Output($outPath, 'F');
                    $outputFiles[] = $outPath;
                }
            } else {
                // Split by ranges
                $pageNumbers = $this->parsePageRanges($ranges);

                $pdf = new \setasign\Fpdi\Tcpdf\Fpdi();
                $pdf->setPrintHeader(false);
                $pdf->setPrintFooter(false);
                $pdf->setSourceFile($inputPath);

                foreach ($pageNumbers as $pageNum) {
                    $tplIdx = $pdf->importPage($pageNum);
                    $size = $pdf->getTemplateSize($tplIdx);
                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($tplIdx);
                }

                $outPath = $outputDir . '/split_result.pdf';
                $pdf->Output($outPath, 'F');
                $outputFiles[] = $outPath;
            }
        } catch (\Exception $e) {
            log_message('error', 'PDF Split Error: ' . $e->getMessage());
        }

        return $outputFiles;
    }

    /**
     * Rotate PDF pages
     * @param int $angle Rotation angle: 90, 180, 270
     * @param string $pageSelection 'all' or comma-separated page numbers
     */
    public function rotate(string $inputPath, string $outputPath, int $angle = 90, string $pageSelection = 'all'): bool
    {
        try {
            $pdf = new \setasign\Fpdi\Tcpdf\Fpdi();
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);

            $totalPages = $pdf->setSourceFile($inputPath);
            $rotatePages = ($pageSelection === 'all')
                ? range(1, $totalPages)
                : $this->parsePageRanges($pageSelection);

            for ($i = 1; $i <= $totalPages; $i++) {
                $tplIdx = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($tplIdx);

                if (in_array($i, $rotatePages)) {
                    // For 90/270 rotation, swap width/height
                    if ($angle === 90 || $angle === 270) {
                        $pdf->AddPage(
                            $size['orientation'] === 'P' ? 'L' : 'P',
                            [$size['width'], $size['height']]
                        );
                    } else {
                        $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    }
                    // Apply rotation using TCPDF
                    $pdf->StartTransform();
                    switch ($angle) {
                        case 90:
                            $pdf->Rotate(-90, 0, 0);
                            $pdf->useTemplate($tplIdx, -$size['height'], 0, null, null, false);
                            break;
                        case 180:
                            $pdf->Rotate(-180, $size['width'] / 2, $size['height'] / 2);
                            $pdf->useTemplate($tplIdx, 0, 0, null, null, false);
                            break;
                        case 270:
                            $pdf->Rotate(-270, 0, 0);
                            $pdf->useTemplate($tplIdx, 0, -$size['width'], null, null, false);
                            break;
                    }
                    $pdf->StopTransform();
                } else {
                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($tplIdx);
                }
            }

            $pdf->Output($outputPath, 'F');
            return file_exists($outputPath);
        } catch (\Exception $e) {
            log_message('error', 'PDF Rotate Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete specific pages from PDF
     */
    public function deletePages(string $inputPath, string $outputPath, string $pagesToDelete): bool
    {
        try {
            $deletePages = $this->parsePageRanges($pagesToDelete);

            $pdf = new \setasign\Fpdi\Tcpdf\Fpdi();
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);

            $totalPages = $pdf->setSourceFile($inputPath);
            $addedPages = 0;

            for ($i = 1; $i <= $totalPages; $i++) {
                if (!in_array($i, $deletePages)) {
                    $tplIdx = $pdf->importPage($i);
                    $size = $pdf->getTemplateSize($tplIdx);

                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($tplIdx);
                    $addedPages++;
                }
            }

            if ($addedPages === 0) {
                return false; // Can't delete all pages
            }

            $pdf->Output($outputPath, 'F');
            return file_exists($outputPath);
        } catch (\Exception $e) {
            log_message('error', 'PDF Delete Pages Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Extract specific pages from PDF
     */
    public function extractPages(string $inputPath, string $outputPath, string $pageRanges): bool
    {
        try {
            $pages = $this->parsePageRanges($pageRanges);

            $pdf = new \setasign\Fpdi\Tcpdf\Fpdi();
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            $pdf->setSourceFile($inputPath);

            foreach ($pages as $pageNum) {
                $tplIdx = $pdf->importPage($pageNum);
                $size = $pdf->getTemplateSize($tplIdx);

                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($tplIdx);
            }

            $pdf->Output($outputPath, 'F');
            return file_exists($outputPath);
        } catch (\Exception $e) {
            log_message('error', 'PDF Extract Pages Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Convert JPG images to PDF
     */
    public function jpgToPdf(array $imagePaths, string $outputPath, string $pageSize = 'A4', string $orientation = 'P'): bool
    {
        try {
            $pdf = new \TCPDF($orientation, 'mm', $pageSize, true, 'UTF-8', false);
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            $pdf->SetAutoPageBreak(false, 0);

            foreach ($imagePaths as $imgPath) {
                if (!file_exists($imgPath)) continue;

                $imgInfo = getimagesize($imgPath);
                if (!$imgInfo) continue;

                $imgWidth  = $imgInfo[0];
                $imgHeight = $imgInfo[1];

                // Determine page orientation based on image
                $imgOrientation = ($imgWidth > $imgHeight) ? 'L' : 'P';
                $pdf->AddPage($imgOrientation, $pageSize);

                // Get page dimensions
                $pageWidth = $pdf->getPageWidth();
                $pageHeight = $pdf->getPageHeight();

                // Scale image to fit page
                $ratio = min($pageWidth / $imgWidth, $pageHeight / $imgHeight);
                $newWidth  = $imgWidth * $ratio;
                $newHeight = $imgHeight * $ratio;

                // Center image
                $x = ($pageWidth - $newWidth) / 2;
                $y = ($pageHeight - $newHeight) / 2;

                $pdf->Image($imgPath, $x, $y, $newWidth, $newHeight);
            }

            $pdf->Output($outputPath, 'F');
            return file_exists($outputPath);
        } catch (\Exception $e) {
            log_message('error', 'JPG to PDF Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Convert PDF pages to JPG images (using GD library with Imagick fallback)
     */
    public function pdfToJpg(string $inputPath, string $outputDir, int $dpi = 150): array
    {
        $outputFiles = [];

        try {
            // Try Imagick first
            if (extension_loaded('imagick')) {
                $imagick = new \Imagick();
                $imagick->setResolution($dpi, $dpi);
                $imagick->readImage($inputPath);

                $pageCount = $imagick->getNumberImages();

                for ($i = 0; $i < $pageCount; $i++) {
                    $imagick->setIteratorIndex($i);
                    $imagick->setImageFormat('jpeg');
                    $imagick->setImageCompressionQuality(85);

                    // Flatten to remove transparency
                    $imagick->setImageBackgroundColor('white');
                    $imagick = $imagick->flattenImages();

                    $outPath = $outputDir . '/page_' . ($i + 1) . '.jpg';
                    $imagick->writeImage($outPath);
                    $outputFiles[] = $outPath;
                }

                $imagick->clear();
                $imagick->destroy();
            } else {
                // Fallback: GD cannot directly read PDF, log a message
                log_message('warning', 'PDF to JPG: Imagick extension not available. This feature requires Imagick.');
                return [];
            }
        } catch (\Exception $e) {
            log_message('error', 'PDF to JPG Error: ' . $e->getMessage());
        }

        return $outputFiles;
    }

    /**
     * Get PDF page count
     */
    public function getPageCount(string $filePath): int
    {
        try {
            $pdf = new \setasign\Fpdi\Tcpdf\Fpdi();
            return $pdf->setSourceFile($filePath);
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Parse page ranges string (e.g. "1-3,5,7-10") into array of page numbers
     */
    protected function parsePageRanges(string $ranges): array
    {
        $pages = [];
        $parts = explode(',', $ranges);

        foreach ($parts as $part) {
            $part = trim($part);
            if (strpos($part, '-') !== false) {
                [$start, $end] = explode('-', $part, 2);
                $start = max(1, (int) $start);
                $end   = max($start, (int) $end);
                for ($i = $start; $i <= $end; $i++) {
                    $pages[] = $i;
                }
            } else {
                $page = (int) $part;
                if ($page > 0) {
                    $pages[] = $page;
                }
            }
        }

        return array_unique($pages);
    }

    /**
     * Convert PDF to Word (DOCX) preserving logos, images, tables, fonts, and page layouts
     */
    public function pdfToWord(string $inputPath, string $outputPath): bool
    {
        try {
            $pythonPath = '"C:\\Program Files\\Python313\\python.exe"';
            $scriptPath = escapeshellarg(APPPATH . 'ThirdParty/scripts/pymupdf_doc_converter.py');
            $cmd = "{$pythonPath} {$scriptPath} " . escapeshellarg($inputPath) . " " . escapeshellarg($outputPath) . " 2>&1";

            $output = [];
            $returnCode = 0;
            exec($cmd, $output, $returnCode);

            log_message('info', 'PDF to Word Python Output: ' . implode("\n", $output));

            if (file_exists($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        } catch (\Exception $e) {
            log_message('error', 'PDF to Word Python Error: ' . $e->getMessage());
        }

        return $this->pdfToWordFallback($inputPath, $outputPath);
    }

    /**
     * Fallback PDF to Word (Text mode)
     */
    public function pdfToWordFallback(string $inputPath, string $outputPath): bool
    {
        try {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($inputPath);
            $pages = $pdf->getPages();

            $phpWord = new \PhpOffice\PhpWord\PhpWord();

            foreach ($pages as $i => $page) {
                $section = $phpWord->addSection();
                $text = $page->getText();

                $paragraphs = explode("\n", $text);
                foreach ($paragraphs as $p) {
                    $p = trim($p);
                    if (!empty($p)) {
                        $section->addText(htmlspecialchars($p));
                    }
                }
            }

            $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($outputPath);

            return file_exists($outputPath);
        } catch (\Exception $e) {
            log_message('error', 'PDF to Word Fallback Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Convert Word (DOCX/DOC) to PDF
     */
    public function wordToPdf(string $inputPath, string $outputPath): bool
    {
        try {
            $pythonPath = '"C:\\Program Files\\Python313\\python.exe"';
            $scriptPath = escapeshellarg(APPPATH . 'ThirdParty/scripts/docx2pdf_converter.py');
            $cmd = "{$pythonPath} {$scriptPath} " . escapeshellarg($inputPath) . " " . escapeshellarg($outputPath) . " 2>&1";

            $output = [];
            $returnCode = 0;
            exec($cmd, $output, $returnCode);

            log_message('info', 'Word to PDF Python Output: ' . implode("\n", $output));

            if (file_exists($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        } catch (\Exception $e) {
            log_message('error', 'Word to PDF Python Error: ' . $e->getMessage());
        }

        return $this->wordToPdfFallback($inputPath, $outputPath);
    }

    /**
     * Fallback Word to PDF
     */
    public function wordToPdfFallback(string $inputPath, string $outputPath): bool
    {
        try {
            $phpWord = \PhpOffice\PhpWord\IOFactory::load($inputPath);

            $tcpdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
            $tcpdf->setPrintHeader(false);
            $tcpdf->setPrintFooter(false);
            $tcpdf->SetMargins(15, 15, 15);
            $tcpdf->AddPage();
            $tcpdf->SetFont('helvetica', '', 11);

            $html = '';
            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    if (method_exists($element, 'getText')) {
                        $text = $element->getText();
                        if (is_string($text) && !empty(trim($text))) {
                            $html .= '<p>' . htmlspecialchars($text) . '</p>';
                        }
                    } elseif (method_exists($element, 'getElements')) {
                        foreach ($element->getElements() as $child) {
                            if (method_exists($child, 'getText')) {
                                $cText = $child->getText();
                                if (is_string($cText)) {
                                    $html .= '<span>' . htmlspecialchars($cText) . '</span>';
                                }
                            }
                        }
                        $html .= '<br>';
                    }
                }
            }

            if (empty(trim($html))) {
                $html = '<p>Word Document converted to PDF.</p>';
            }

            $tcpdf->writeHTML($html, true, false, true, false, '');
            $tcpdf->Output($outputPath, 'F');

            return file_exists($outputPath);
        } catch (\Exception $e) {
            log_message('error', 'Word to PDF Fallback Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Protect PDF with password using PyMuPDF AES-256
     */
    public function protectPdf(string $inputPath, string $outputPath, string $password): bool
    {
        try {
            $pythonPath = '"C:\\Program Files\\Python313\\python.exe"';
            $scriptPath = escapeshellarg(APPPATH . 'ThirdParty/scripts/protect_pdf.py');
            $cmd = "{$pythonPath} {$scriptPath} " . escapeshellarg($inputPath) . " " . escapeshellarg($outputPath) . " " . escapeshellarg($password) . " 2>&1";

            $output = [];
            $returnCode = 0;
            exec($cmd, $output, $returnCode);

            log_message('info', 'Protect PDF Python Output: ' . implode("\n", $output));

            if (file_exists($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        } catch (\Exception $e) {
            log_message('error', 'Protect PDF Error: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Watermark PDF with custom text using PyMuPDF
     */
    public function watermarkPdf(string $inputPath, string $outputPath, string $text, string $opacity = 'medium', int $angle = 45): bool
    {
        try {
            $pythonPath = '"C:\\Program Files\\Python313\\python.exe"';
            $scriptPath = escapeshellarg(APPPATH . 'ThirdParty/scripts/watermark_pdf.py');
            $cmd = "{$pythonPath} {$scriptPath} " . escapeshellarg($inputPath) . " " . escapeshellarg($outputPath) . " " . escapeshellarg($text) . " " . escapeshellarg($opacity) . " {$angle} 2>&1";

            $output = [];
            $returnCode = 0;
            exec($cmd, $output, $returnCode);

            log_message('info', 'Watermark PDF Python Output: ' . implode("\n", $output));

            if (file_exists($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        } catch (\Exception $e) {
            log_message('error', 'Watermark PDF Error: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Compress PDF using PyMuPDF
     */
    public function compressPdf(string $inputPath, string $outputPath, string $level = 'recommended'): bool
    {
        try {
            $pythonPath = '"C:\\Program Files\\Python313\\python.exe"';
            $scriptPath = escapeshellarg(APPPATH . 'ThirdParty/scripts/compress_pdf.py');
            $cmd = "{$pythonPath} {$scriptPath} " . escapeshellarg($inputPath) . " " . escapeshellarg($outputPath) . " " . escapeshellarg($level) . " 2>&1";

            $output = [];
            $returnCode = 0;
            exec($cmd, $output, $returnCode);

            log_message('info', 'Compress PDF Output: ' . implode("\n", $output));

            if (file_exists($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        } catch (\Exception $e) {
            log_message('error', 'Compress PDF Error: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Unlock PDF using PyMuPDF
     */
    public function unlockPdf(string $inputPath, string $outputPath, string $password = ''): bool
    {
        try {
            $pythonPath = '"C:\\Program Files\\Python313\\python.exe"';
            $scriptPath = escapeshellarg(APPPATH . 'ThirdParty/scripts/unlock_pdf.py');
            $cmd = "{$pythonPath} {$scriptPath} " . escapeshellarg($inputPath) . " " . escapeshellarg($outputPath) . " " . escapeshellarg($password) . " 2>&1";

            $output = [];
            $returnCode = 0;
            exec($cmd, $output, $returnCode);

            log_message('info', 'Unlock PDF Output: ' . implode("\n", $output));

            if (file_exists($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        } catch (\Exception $e) {
            log_message('error', 'Unlock PDF Error: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Number PDF using PyMuPDF
     */
    public function numberPdf(string $inputPath, string $outputPath, string $position = 'bottom_center', string $format = 'page_x_of_y'): bool
    {
        try {
            $pythonPath = '"C:\\Program Files\\Python313\\python.exe"';
            $scriptPath = escapeshellarg(APPPATH . 'ThirdParty/scripts/number_pdf.py');
            $cmd = "{$pythonPath} {$scriptPath} " . escapeshellarg($inputPath) . " " . escapeshellarg($outputPath) . " " . escapeshellarg($position) . " " . escapeshellarg($format) . " 2>&1";

            $output = [];
            $returnCode = 0;
            exec($cmd, $output, $returnCode);

            log_message('info', 'Number PDF Output: ' . implode("\n", $output));

            if (file_exists($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        } catch (\Exception $e) {
            log_message('error', 'Number PDF Error: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Remove Watermark from PDF using PyMuPDF
     */
    public function removeWatermarkPdf(string $inputPath, string $outputPath, string $watermarkText = ''): bool
    {
        try {
            $pythonPath = '"C:\\Program Files\\Python313\\python.exe"';
            $scriptPath = escapeshellarg(APPPATH . 'ThirdParty/scripts/remove_watermark_pdf.py');
            $cmd = "{$pythonPath} {$scriptPath} --input " . escapeshellarg($inputPath) . " --output " . escapeshellarg($outputPath) . " --text " . escapeshellarg($watermarkText) . " 2>&1";

            $output = [];
            $returnCode = 0;
            exec($cmd, $output, $returnCode);

            log_message('info', 'Remove Watermark PDF Output: ' . implode("\n", $output));

            if (file_exists($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        } catch (\Exception $e) {
            log_message('error', 'Remove Watermark PDF Error: ' . $e->getMessage());
        }

        return false;
    }
}






