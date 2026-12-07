<?php

namespace App\Libraries;

/**
 * Image Processor Library
 * Uses GD Library for image manipulation
 */
class ImageProcessor
{
    /**
     * Compress an image
     * @param int $quality 1-100 (lower = more compression)
     */
    public function compress(string $inputPath, string $outputPath, int $quality = 75): bool
    {
        try {
            $imageInfo = getimagesize($inputPath);
            if (!$imageInfo) return false;

            $mime = $imageInfo['mime'];
            $image = $this->createImageFromFile($inputPath, $mime);
            if (!$image) return false;

            $ext = strtolower(pathinfo($outputPath, PATHINFO_EXTENSION));

            switch ($ext) {
                case 'jpg':
                case 'jpeg':
                    $result = imagejpeg($image, $outputPath, $quality);
                    break;
                case 'png':
                    // PNG compression: 0 (none) to 9 (max), map from quality
                    $pngQuality = max(0, min(9, (int) round((100 - $quality) / 11)));
                    $result = imagepng($image, $outputPath, $pngQuality);
                    break;
                case 'webp':
                    $result = imagewebp($image, $outputPath, $quality);
                    break;
                default:
                    $result = imagejpeg($image, $outputPath, $quality);
            }

            imagedestroy($image);
            return $result;
        } catch (\Exception $e) {
            log_message('error', 'Image Compress Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Resize an image
     * @param int $width Target width (0 = auto from height)
     * @param int $height Target height (0 = auto from width)
     * @param bool $maintainRatio Maintain aspect ratio
     */
    public function resize(string $inputPath, string $outputPath, int $width, int $height, bool $maintainRatio = true, int $quality = 90): bool
    {
        try {
            $imageInfo = getimagesize($inputPath);
            if (!$imageInfo) return false;

            $origWidth  = $imageInfo[0];
            $origHeight = $imageInfo[1];
            $mime       = $imageInfo['mime'];

            // Calculate dimensions
            if ($maintainRatio) {
                if ($width > 0 && $height > 0) {
                    $ratio = min($width / $origWidth, $height / $origHeight);
                    $newWidth  = (int) round($origWidth * $ratio);
                    $newHeight = (int) round($origHeight * $ratio);
                } elseif ($width > 0) {
                    $ratio = $width / $origWidth;
                    $newWidth  = $width;
                    $newHeight = (int) round($origHeight * $ratio);
                } elseif ($height > 0) {
                    $ratio = $height / $origHeight;
                    $newWidth  = (int) round($origWidth * $ratio);
                    $newHeight = $height;
                } else {
                    return false;
                }
            } else {
                $newWidth  = $width > 0 ? $width : $origWidth;
                $newHeight = $height > 0 ? $height : $origHeight;
            }

            $source = $this->createImageFromFile($inputPath, $mime);
            if (!$source) return false;

            $dest = imagecreatetruecolor($newWidth, $newHeight);

            // Preserve transparency for PNG
            if ($mime === 'image/png') {
                imagealphablending($dest, false);
                imagesavealpha($dest, true);
                $transparent = imagecolorallocatealpha($dest, 0, 0, 0, 127);
                imagefill($dest, 0, 0, $transparent);
            }

            imagecopyresampled($dest, $source, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

            $ext = strtolower(pathinfo($outputPath, PATHINFO_EXTENSION));
            $result = $this->saveImage($dest, $outputPath, $ext, $quality);

            imagedestroy($source);
            imagedestroy($dest);

            return $result;
        } catch (\Exception $e) {
            log_message('error', 'Image Resize Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Convert JPG to PNG
     */
    public function jpgToPng(string $inputPath, string $outputPath): bool
    {
        try {
            $image = imagecreatefromjpeg($inputPath);
            if (!$image) return false;

            imagesavealpha($image, true);
            $result = imagepng($image, $outputPath, 6);
            imagedestroy($image);

            return $result;
        } catch (\Exception $e) {
            log_message('error', 'JPG to PNG Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Convert PNG to JPG
     * @param string $bgColor Hex color for transparent areas (e.g. 'FFFFFF')
     */
    public function pngToJpg(string $inputPath, string $outputPath, int $quality = 90, string $bgColor = 'FFFFFF'): bool
    {
        try {
            $image = imagecreatefrompng($inputPath);
            if (!$image) return false;

            $width  = imagesx($image);
            $height = imagesy($image);

            // Create new image with solid background
            $newImage = imagecreatetruecolor($width, $height);

            // Parse background color
            $r = hexdec(substr($bgColor, 0, 2));
            $g = hexdec(substr($bgColor, 2, 2));
            $b = hexdec(substr($bgColor, 4, 2));

            $bgColorAlloc = imagecolorallocate($newImage, $r, $g, $b);
            imagefill($newImage, 0, 0, $bgColorAlloc);

            // Copy the PNG onto the background
            imagecopy($newImage, $image, 0, 0, 0, 0, $width, $height);

            $result = imagejpeg($newImage, $outputPath, $quality);

            imagedestroy($image);
            imagedestroy($newImage);

            return $result;
        } catch (\Exception $e) {
            log_message('error', 'PNG to JPG Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create GD image resource from file
     */
    protected function createImageFromFile(string $path, string $mime)
    {
        // Try automatic format detection first
        $data = @file_get_contents($path);
        if ($data !== false) {
            $im = @imagecreatefromstring($data);
            if ($im !== false) {
                return $im;
            }
        }

        switch ($mime) {
            case 'image/jpeg':
                return @imagecreatefromjpeg($path);
            case 'image/png':
                return @imagecreatefrompng($path);
            case 'image/webp':
                return @imagecreatefromwebp($path);
            case 'image/gif':
                return @imagecreatefromgif($path);
            case 'image/avif':
                if (function_exists('imagecreatefromavif')) {
                    return @imagecreatefromavif($path);
                }
                return null;
            default:
                return null;
        }
    }

    /**
     * Save GD image to file
     */
    protected function saveImage($image, string $path, string $ext, int $quality = 90): bool
    {
        switch ($ext) {
            case 'jpg':
            case 'jpeg':
                return imagejpeg($image, $path, $quality);
            case 'png':
                $pngQuality = max(0, min(9, (int) round((100 - $quality) / 11)));
                return imagepng($image, $path, $pngQuality);
            case 'webp':
                return imagewebp($image, $path, $quality);
            case 'gif':
                return imagegif($image, $path);
            default:
                return imagejpeg($image, $path, $quality);
        }
    }

    /**
     * Crop an image
     */
    public function crop(string $inputPath, string $outputPath, int $x, int $y, int $w, int $h, int $quality = 90): bool
    {
        try {
            $imageInfo = getimagesize($inputPath);
            if (!$imageInfo) return false;

            $source = $this->createImageFromFile($inputPath, $imageInfo['mime']);
            if (!$source) return false;

            $cropped = imagecrop($source, ['x' => $x, 'y' => $y, 'width' => $w, 'height' => $h]);
            if (!$cropped) {
                imagedestroy($source);
                return false;
            }

            $ext = strtolower(pathinfo($outputPath, PATHINFO_EXTENSION));
            $result = $this->saveImage($cropped, $outputPath, $ext, $quality);

            imagedestroy($source);
            imagedestroy($cropped);

            return $result;
        } catch (\Exception $e) {
            log_message('error', 'Image Crop Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Convert image to WebP
     */
    public function convertToWebp(string $inputPath, string $outputPath, int $quality = 85): bool
    {
        try {
            $imageInfo = getimagesize($inputPath);
            if (!$imageInfo) return false;

            $source = $this->createImageFromFile($inputPath, $imageInfo['mime']);
            if (!$source) return false;

            $result = imagewebp($source, $outputPath, $quality);
            imagedestroy($source);

            return $result;
        } catch (\Exception $e) {
            log_message('error', 'Convert to WebP Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Rotate an image
     */
    public function rotate(string $inputPath, string $outputPath, int $angle = 90, int $quality = 90): bool
    {
        try {
            $imageInfo = getimagesize($inputPath);
            if (!$imageInfo) return false;

            $source = $this->createImageFromFile($inputPath, $imageInfo['mime']);
            if (!$source) return false;

            // imagerotate uses counter-clockwise angle
            $rotated = imagerotate($source, -$angle, 0);
            if (!$rotated) {
                imagedestroy($source);
                return false;
            }

            $ext = strtolower(pathinfo($outputPath, PATHINFO_EXTENSION));
            $result = $this->saveImage($rotated, $outputPath, $ext, $quality);

            imagedestroy($source);
            imagedestroy($rotated);

            return $result;
        } catch (\Exception $e) {
            log_message('error', 'Image Rotate Error: ' . $e->getMessage());
            return false;
        }
    }
}

