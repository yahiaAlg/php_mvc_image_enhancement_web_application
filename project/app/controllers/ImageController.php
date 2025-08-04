<?php
// File: app/controllers/ImageController.php

namespace App\Controllers;

use App\Models\Image;
use App\Models\ProcessingHistory;
use App\Core\ImageProcessor;
use App\Core\Validator;

class ImageController extends BaseController
{
    private $imageModel;
    private $historyModel;
    private $processor;
    private $validator;

    public function __construct()
    {
        $this->imageModel = new Image();
        $this->historyModel = new ProcessingHistory();
        $this->processor = new ImageProcessor();
        $this->validator = new Validator();
    }

    public function upload()
    {
        $this->view('image/upload', [
            'title' => 'Upload Image'
        ]);
    }

    public function handleUpload()
    {
        if (!isset($_FILES['image'])) {
            $this->json(['error' => 'No file uploaded'], 400);
            return;
        }

        if (!$this->validator->validateImageUpload($_FILES['image'])) {
            $this->json(['errors' => $this->validator->getErrors()], 400);
            return;
        }

        $file = $_FILES['image'];
        $filename = uniqid() . '_' . $file['name'];
        $originalPath = UPLOAD_PATH . '/original/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $originalPath)) {
            $this->json(['error' => 'Failed to save uploaded file'], 500);
            return;
        }

        $imageInfo = getimagesize($originalPath);
        $imageId = $this->imageModel->create([
            'filename' => $filename,
            'original_path' => $originalPath,
            'file_size' => $file['size'],
            'dimensions' => $imageInfo[0] . 'x' . $imageInfo[1],
            'format' => strtolower(pathinfo($filename, PATHINFO_EXTENSION)),
            'status' => 'uploaded'
        ]);

        $this->json([
            'success' => true,
            'image_id' => $imageId,
            'redirect' => "/enhance/{$imageId}"
        ]);
    }

    public function enhance($id)
    {
        $image = $this->imageModel->find($id);

        if (!$image) {
            $this->view('errors/404');
            return;
        }

        $this->view('image/enhance', [
            'title' => 'Enhance Image',
            'image' => $image
        ]);
    }

    public function processEnhancement($id)
    {
        $image = $this->imageModel->find($id);

        if (!$image) {
            $this->json(['error' => 'Image not found'], 404);
            return;
        }

        $algorithm = $_POST['algorithm'] ?? '';
        $parameters = $_POST['parameters'] ?? [];

        if (empty($algorithm)) {
            $this->json(['error' => 'Algorithm not specified'], 400);
            return;
        }

        // Update status to processing
        $this->imageModel->updateStatus($id, 'processing');

        try {
            $result = $this->processor->processImage($image['original_path'], $algorithm, $parameters);

            if (!$result) {
                throw new Exception('Processing failed');
            }

            $enhancedFilename = 'enhanced_' . $image['filename'];
            $enhancedPath = UPLOAD_PATH . '/enhanced/' . $enhancedFilename;

            if (!$this->processor->saveImage($result['image'], $enhancedPath, $image['format'])) {
                throw new Exception('Failed to save enhanced image');
            }

            // Update image record
            $this->imageModel->update($id, [
                'enhanced_path' => $enhancedPath,
                'status' => 'completed'
            ]);

            // Add processing history
            $this->historyModel->addProcessingRecord(
                $id,
                $algorithm,
                $parameters,
                $result['processing_time']
            );

            $this->json([
                'success' => true,
                'redirect' => "/result/{$id}"
            ]);
        } catch (Exception $e) {
            $this->imageModel->updateStatus($id, 'failed');
            $this->json(['error' => 'Processing failed: ' . $e->getMessage()], 500);
        }
    }

    public function result($id)
    {
        $image = $this->imageModel->find($id);
        $history = $this->historyModel->getByImageId($id);

        if (!$image) {
            $this->view('errors/404');
            return;
        }

        $this->view('image/result', [
            'title' => 'Enhancement Result',
            'image' => $image,
            'history' => $history
        ]);
    }

    public function gallery()
    {
        $images = $this->imageModel->getByStatus('completed');

        $this->view('image/gallery', [
            'title' => 'Image Gallery',
            'images' => $images
        ]);
    }
}
