<?php
// File: tests/ImageProcessorTest.php
use PHPUnit\Framework\TestCase;
use App\Core\ImageProcessor;

class ImageProcessorTest extends TestCase
{
    private $processor;
    private $testImagePath;

    protected function setUp(): void
    {
        $this->processor = new ImageProcessor();
        $this->testImagePath = __DIR__ . '/fixtures/test-image.jpg';

        // Create a test image if it doesn't exist
        if (!file_exists($this->testImagePath)) {
            $this->createTestImage();
        }
    }

    public function testSuperResolution()
    {
        $result = $this->processor->superResolution($this->testImagePath, 2);
        $this->assertNotFalse($result);
        $this->assertTrue(is_resource($result));
    }

    public function testDenoiseImage()
    {
        $result = $this->processor->denoiseImage($this->testImagePath, 10);
        $this->assertNotFalse($result);
        $this->assertTrue(is_resource($result));
    }

    public function testSharpenImage()
    {
        $result = $this->processor->sharpenImage($this->testImagePath, 1.0);
        $this->assertNotFalse($result);
        $this->assertTrue(is_resource($result));
    }

    public function testEnhanceContrast()
    {
        $result = $this->processor->enhanceContrast($this->testImagePath, 2.0);
        $this->assertNotFalse($result);
        $this->assertTrue(is_resource($result));
    }

    public function testCorrectColors()
    {
        $result = $this->processor->correctColors($this->testImagePath, 1.2);
        $this->assertNotFalse($result);
        $this->assertTrue(is_resource($result));
    }

    private function createTestImage()
    {
        $image = imagecreatetruecolor(100, 100);
        $color = imagecolorallocate($image, 255, 0, 0);
        imagefill($image, 0, 0, $color);

        $dir = dirname($this->testImagePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        imagejpeg($image, $this->testImagePath, 90);
        imagedestroy($image);
    }

    protected function tearDown(): void
    {
        if (file_exists($this->testImagePath)) {
            unlink($this->testImagePath);
        }
    }
}
