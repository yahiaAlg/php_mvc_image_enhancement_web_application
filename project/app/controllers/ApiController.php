<?php
// File: app/controllers/ApiController.php

namespace App\Controllers;

use App\Models\Image;

class ApiController extends BaseController
{
    private $imageModel;

    public function __construct()
    {
        $this->imageModel = new Image();
    }

    public function getImages()
    {
        $status = $_GET['status'] ?? 'all';

        if ($status === 'all') {
            $images = $this->imageModel->findAll();
        } else {
            $images = $this->imageModel->getByStatus($status);
        }

        $this->json(['images' => $images]);
    }

    public function processImage()
    {
        // Handle AJAX processing requests
        $imageId = $_POST['image_id'] ?? null;
        $algorithm = $_POST['algorithm'] ?? null;

        if (!$imageId || !$algorithm) {
            $this->json(['error' => 'Missing parameters'], 400);
            return;
        }

        // Redirect to ImageController for actual processing
        $imageController = new ImageController();
        $imageController->processEnhancement($imageId);
    }
}
