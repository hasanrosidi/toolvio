<?php

namespace App\Libraries;

class FileValidator
{
    /**
     * Validate uploaded file
     */
    public function validate($file, array $config): array
    {
        $errors = [];

        if (!$file->isValid()) {
            return ['File upload failed: ' . $file->getErrorString()];
        }

        $rawExtConfig = $config['allowed_extensions'] ?? '';
        $allowedExts = array_map('trim', explode(',', $rawExtConfig));

        // Check if wildcard '*' is allowed
        $allowAll = in_array('*', $allowedExts) || empty($rawExtConfig) || $rawExtConfig === '*';

        // Check extension
        $ext = strtolower($file->getClientExtension() ?: $file->getExtension());

        if (!$allowAll && !empty($allowedExts[0]) && !in_array($ext, $allowedExts)) {
            $errors[] = 'File type .' . $ext . ' is not allowed. Accepted: ' . implode(', ', $allowedExts);
        }

        // Check MIME type safely (handle finfo_file warning gracefully)
        $mime = null;
        try {
            $mime = @$file->getMimeType();
        } catch (\Throwable $t) {
            $mime = null;
        }

        if (empty($mime) || $mime === 'application/octet-stream') {
            $mime = $file->getClientMimeType();
        }

        // Clean MIME type (remove charset details like ; charset=binary)
        if (!empty($mime)) {
            $mime = trim(explode(';', $mime)[0]);
        }

        if (!$allowAll) {
            $allowedMimes = $this->getValidMimes($allowedExts);
            log_message('error', 'File Validation Debug: name=' . $file->getName() . ', ext=' . $ext . ', mime=' . ($mime ?? 'NULL') . ', allowed=' . implode('|', $allowedMimes));

            // Fallback: If MIME is application/octet-stream or empty, and extension is allowed, let it pass
            $isGenericMime = empty($mime) || $mime === 'application/octet-stream';

            if ($isGenericMime && in_array($ext, $allowedExts)) {
                // Valid extension with generic mime, allow it as fallback
            } else if (!empty($allowedMimes) && !in_array($mime, $allowedMimes)) {
                $errors[] = 'Invalid file type detected.';
            }
        }

        // Check file size
        $maxSizeMb = $config['max_file_size_mb'] ?? 10;
        if ($file->getSizeByUnit('mb') > $maxSizeMb) {
            $errors[] = 'File size exceeds the maximum of ' . $maxSizeMb . ' MB.';
        }

        return $errors;
    }

    /**
     * Validate multiple files
     */
    public function validateMultiple(array $files, array $config): array
    {
        $errors = [];

        // Check file count
        $maxFiles = $config['max_files'] ?? 1;
        if (count($files) > $maxFiles) {
            $errors[] = 'Maximum ' . $maxFiles . ' file(s) allowed.';
            return $errors;
        }

        foreach ($files as $i => $file) {
            $fileErrors = $this->validate($file, $config);
            foreach ($fileErrors as $err) {
                $errors[] = 'File ' . ($i + 1) . ': ' . $err;
            }
        }

        return $errors;
    }

    /**
     * Get valid MIME types for extensions
     */
    protected function getValidMimes(array $extensions): array
    {
        $mimeMap = [
            'pdf'  => ['application/pdf', 'application/x-pdf'],
            'jpg'  => ['image/jpeg', 'image/pjpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif'],
            'jpeg' => ['image/jpeg', 'image/pjpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif'],
            'png'  => ['image/jpeg', 'image/pjpeg', 'image/png', 'image/x-png', 'image/webp', 'image/gif', 'image/avif'],
            'webp' => ['image/jpeg', 'image/pjpeg', 'image/png', 'image/x-png', 'image/webp', 'image/gif', 'image/avif'],
            'gif'  => ['image/jpeg', 'image/pjpeg', 'image/png', 'image/x-png', 'image/webp', 'image/gif', 'image/avif'],
            'avif' => ['image/jpeg', 'image/pjpeg', 'image/png', 'image/x-png', 'image/webp', 'image/gif', 'image/avif'],
            'doc'  => ['application/msword'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'xls'  => ['application/vnd.ms-excel'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
            'txt'  => ['text/plain'],
            'csv'  => ['text/csv', 'text/plain'],
            'zip'  => ['application/zip', 'application/x-zip-compressed'],
        ];

        $mimes = [];
        foreach ($extensions as $ext) {
            if (isset($mimeMap[$ext])) {
                $mimes = array_merge($mimes, $mimeMap[$ext]);
            }
        }

        return array_unique($mimes);
    }
}
