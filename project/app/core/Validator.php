<?php
// File: app/core/Validator.php

namespace App\Core;

class Validator
{
    private $errors = [];

    public function validateImageUpload($file)
    {
        $config = require BASE_PATH . '/config/opencv.php';

        // Check if file was uploaded
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            $this->errors[] = 'No file uploaded';
            return false;
        }

        // Check file size
        if ($file['size'] > $config['max_image_size']) {
            $this->errors[] = 'File size exceeds maximum allowed size';
            return false;
        }

        // Check file type
        $imageInfo = getimagesize($file['tmp_name']);
        if (!$imageInfo) {
            $this->errors[] = 'Invalid image file';
            return false;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $config['allowed_formats'])) {
            $this->errors[] = 'Unsupported file format';
            return false;
        }

        // Check dimensions
        if (
            $imageInfo[0] > $config['max_dimensions']['width'] ||
            $imageInfo[1] > $config['max_dimensions']['height']
        ) {
            $this->errors[] = 'Image dimensions exceed maximum allowed size';
            return false;
        }

        return true;
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function hasErrors()
    {
        return !empty($this->errors);
    }
}
