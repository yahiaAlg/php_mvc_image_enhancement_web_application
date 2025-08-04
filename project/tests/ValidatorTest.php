<?php
// File: tests/ValidatorTest.php

use PHPUnit\Framework\TestCase;
use App\Core\Validator;

class ValidatorTest extends TestCase
{
    private $validator;

    protected function setUp(): void
    {
        $this->validator = new Validator();
    }

    public function testValidImageUpload()
    {
        $validFile = [
            'name' => 'test.jpg',
            'tmp_name' => __DIR__ . '/fixtures/test-image.jpg',
            'size' => 1024 * 100, // 100KB
            'error' => UPLOAD_ERR_OK
        ];

        // Create test image
        $this->createTestImage($validFile['tmp_name']);

        $result = $this->validator->validateImageUpload($validFile);
        $this->assertTrue($result);
        $this->assertFalse($this->validator->hasErrors());
    }

    public function testInvalidImageSize()
    {
        $invalidFile = [
            'name' => 'large.jpg',
            'tmp_name' => __DIR__ . '/fixtures/large-image.jpg',
            'size' => 60 * 1024 * 1024, // 60MB
            'error' => UPLOAD_ERR_OK
        ];

        $result = $this->validator->validateImageUpload($invalidFile);
        $this->assertFalse($result);
        $this->assertTrue($this->validator->hasErrors());
    }

    public function testInvalidFileFormat()
    {
        $invalidFile = [
            'name' => 'document.txt',
            'tmp_name' => __DIR__ . '/fixtures/document.txt',
            'size' => 1024,
            'error' => UPLOAD_ERR_OK
        ];

        file_put_contents($invalidFile['tmp_name'], 'This is not an image');

        $result = $this->validator->validateImageUpload($invalidFile);
        $this->assertFalse($result);
        $this->assertTrue($this->validator->hasErrors());

        unlink($invalidFile['tmp_name']);
    }

    private function createTestImage($path)
    {
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $image = imagecreatetruecolor(100, 100);
        $color = imagecolorallocate($image, 0, 255, 0);
        imagefill($image, 0, 0, $color);
        imagejpeg($image, $path, 90);
        imagedestroy($image);
    }
}
