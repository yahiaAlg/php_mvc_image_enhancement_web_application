<?php
// File: app/core/ImageProcessor.php

namespace App\Core;

class ImageProcessor
{
    private $config;

    public function __construct()
    {
        $this->config = require BASE_PATH . '/config/opencv.php';
    }

    public function superResolution($imagePath, $scaleFactor = 2)
    {
        // Note: This requires OpenCV PHP extension
        // For demonstration, we'll use basic GD library upscaling
        $image = $this->loadImage($imagePath);
        if (!$image) return false;

        $width = imagesx($image);
        $height = imagesy($image);

        $newWidth = $width * $scaleFactor;
        $newHeight = $height * $scaleFactor;

        $enhanced = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($enhanced, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        imagedestroy($image);
        return $enhanced;
    }

    public function denoiseImage($imagePath, $strength = 10)
    {
        $image = $this->loadImage($imagePath);
        if (!$image) return false;

        // Apply Gaussian blur for noise reduction
        imagefilter($image, IMG_FILTER_GAUSSIAN_BLUR);
        if ($strength > 10) {
            imagefilter($image, IMG_FILTER_GAUSSIAN_BLUR);
        }

        return $image;
    }

    public function sharpenImage($imagePath, $amount = 1.0)
    {
        $image = $this->loadImage($imagePath);
        if (!$image) return false;

        // Sharpening matrix
        $matrix = array(
            array(0, -1, 0),
            array(-1, 5, -1),
            array(0, -1, 0)
        );

        imageconvolution($image, $matrix, 1, 0);

        return $image;
    }

    public function enhanceContrast($imagePath, $clipLimit = 2.0)
    {
        $image = $this->loadImage($imagePath);
        if (!$image) return false;

        imagefilter($image, IMG_FILTER_CONTRAST, - ($clipLimit * 10));

        return $image;
    }

    public function correctColors($imagePath, $gamma = 1.0)
    {
        $image = $this->loadImage($imagePath);
        if (!$image) return false;

        imagegammacorrect($image, 1.0, $gamma);

        return $image;
    }

    private function loadImage($imagePath)
    {
        $imageInfo = getimagesize($imagePath);

        switch ($imageInfo['mime']) {
            case 'image/jpeg':
                return imagecreatefromjpeg($imagePath);
            case 'image/png':
                return imagecreatefrompng($imagePath);
            case 'image/gif':
                return imagecreatefromgif($imagePath);
            default:
                return false;
        }
    }

    public function saveImage($image, $outputPath, $format = 'jpeg', $quality = 90)
    {
        switch (strtolower($format)) {
            case 'jpeg':
            case 'jpg':
                return imagejpeg($image, $outputPath, $quality);
            case 'png':
                $pngQuality = 9 - round(($quality / 100) * 9);
                return imagepng($image, $outputPath, $pngQuality);
            case 'gif':
                return imagegif($image, $outputPath);
            default:
                return false;
        }
    }

    public function processImage($imagePath, $algorithm, $parameters = [])
    {
        $startTime = microtime(true);

        switch ($algorithm) {
            case 'super_resolution':
                $result = $this->superResolution($imagePath, $parameters['scale_factor'] ?? 2);
                break;
            case 'denoise':
                $result = $this->denoiseImage($imagePath, $parameters['strength'] ?? 10);
                break;
            case 'sharpen':
                $result = $this->sharpenImage($imagePath, $parameters['amount'] ?? 1.0);
                break;
            case 'contrast':
                $result = $this->enhanceContrast($imagePath, $parameters['clip_limit'] ?? 2.0);
                break;
            case 'color_correction':
                $result = $this->correctColors($imagePath, $parameters['gamma'] ?? 1.0);
                break;
            default:
                return false;
        }

        $processingTime = microtime(true) - $startTime;

        return [
            'image' => $result,
            'processing_time' => $processingTime
        ];
    }
}
