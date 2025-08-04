# PHP MVC Image Enhancement Web Application

A professional image enhancement web application built with PHP MVC architecture and OpenCV integration for advanced image processing algorithms.

## Features

- **Super Resolution**: Upscale images while preserving quality
- **Noise Reduction**: Remove unwanted noise and artifacts
- **Image Sharpening**: Enhance image clarity and detail
- **Contrast Enhancement**: Improve image contrast using CLAHE
- **Color Correction**: Gamma correction and color balance

## Requirements

- PHP 8.1 or higher
- MySQL/MariaDB 5.7+
- Apache/Nginx web server
- OpenCV PHP extension (optional for advanced features)
- GD extension (required)
- PDO extension (required)

## Installation

1. **Clone the repository**

   ```bash
   git clone <repository-url>
   cd php-mvc-image-enhancement
   ```

2. **Install dependencies**

   ```bash
   composer install
   ```

3. **Create database**

   ```bash
   mysql -u root -p < database/schema.sql
   ```

4. **Configure environment**

   - Copy `.env.example` to `.env`
   - Update database credentials in `config/database.php`

5. **Set permissions**

   ```bash
   chmod 755 public/uploads/
   chmod 755 public/uploads/original/
   chmod 755 public/uploads/enhanced/
   chmod 755 storage/logs/
   ```

6. **Configure web server**
   - Point document root to `/public` directory
   - Enable URL rewriting

## Directory Structure

```
project-root/
├── app/
│   ├── controllers/     # Application controllers
│   ├── models/         # Data models
│   ├── views/          # View templates
│   └── core/           # Core framework classes
├── config/             # Configuration files
├── public/             # Web accessible files
│   ├── assets/         # CSS, JS, images
│   └── uploads/        # Uploaded and processed images
├── database/           # Database schema and migrations
└── storage/            # Application storage
```

## Usage

1. **Upload Image**: Navigate to `/upload` and select an image file
2. **Choose Enhancement**: Select enhancement algorithm and parameters
3. **Process**: Wait for the processing to complete
4. **Download**: Download the enhanced image from the results page

## API Endpoints

- `GET /api/images` - Get list of images
- `POST /api/process` - Process image enhancement
- `GET /api/images/{id}` - Get specific image details

## OpenCV Integration

For advanced image processing, install OpenCV PHP extension:

```bash
# Ubuntu/Debian
sudo apt-get install php-opencv

# Compile from source
git clone https://github.com/php-opencv/php-opencv.git
cd php-opencv
phpize
./configure
make && make install
```

## Security Features

- File type validation using magic numbers
- Directory traversal prevention
- CSRF protection
- Input sanitization
- Secure file uploads

## Performance Optimization

- Image caching system
- Progressive loading
- Memory management for large images
- Background processing queue

## Contributing

1. Fork the repository
2. Create feature branch
3. Make changes
4. Add tests
5. Submit pull request

## License

This project is licensed under the MIT License.

## Support

For issues and questions, please create an issue in the repository.

# File: docker-compose.yml

version: '3.8'

services:
web:
build: .
ports: - "80:80"
volumes: - .:/var/www/html - ./public/uploads:/var/www/html/public/uploads
depends_on: - database
environment: - DB_HOST=database - DB_NAME=image_enhancement - DB_USER=root - DB_PASS=rootpassword

database:
image: mysql:8.0
ports: - "3306:3306"
environment: - MYSQL_ROOT_PASSWORD=rootpassword - MYSQL_DATABASE=image_enhancement
volumes: - mysql_data:/var/lib/mysql - ./database/schema.sql:/docker-entrypoint-initdb.d/schema.sql

volumes:
mysql_data:

# File: Dockerfile

FROM php:8.1-apache

# Install system dependencies

RUN apt-get update && apt-get install -y \
 libpng-dev \
 libjpeg-dev \
 libfreetype6-dev \
 libonig-dev \
 libxml2-dev \
 zip \
 unzip \
 git \
 curl

# Configure and install PHP extensions

RUN docker-php-ext-configure gd --with-freetype --with-jpeg
RUN docker-php-ext-install pdo pdo_mysql gd mbstring xml

# Enable Apache modules

RUN a2enmod rewrite

# Set working directory

WORKDIR /var/www/html

# Copy application files

COPY . /var/www/html/

# Install Composer

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install PHP dependencies

RUN composer install --no-dev --optimize-autoloader

# Set permissions

RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html/public/uploads
RUN chmod -R 755 /var/www/html/storage

# Configure Apache

COPY docker/apache-config.conf /etc/apache2/sites-available/000-default.conf

EXPOSE 80

CMD ["apache2-foreground"]

# File: docker/apache-config.conf

<VirtualHost \*:80>
DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined

</VirtualHost>

# File: .env.example

# Database Configuration

DB_HOST=localhost
DB_NAME=image_enhancement
DB_USER=root
DB_PASS=

# Application Configuration

APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost

# Upload Configuration

MAX_UPLOAD_SIZE=52428800
UPLOAD_PATH=/uploads

# OpenCV Configuration

OPENCV_ENABLED=false

<?php
// File: tests/ImageProcessorTest.php
<?php
use PHPUnit\Framework\TestCase;
use App\Core\ImageProcessor;

class ImageProcessorTest extends TestCase {
    private $processor;
    private $testImagePath;

    protected function setUp(): void {
        $this->processor = new ImageProcessor();
        $this->testImagePath = __DIR__ . '/fixtures/test-image.jpg';
        
        // Create a test image if it doesn't exist
        if (!file_exists($this->testImagePath)) {
            $this->createTestImage();
        }
    }

    public function testSuperResolution() {
        $result = $this->processor->superResolution($this->testImagePath, 2);
        $this->assertNotFalse($result);
        $this->assertTrue(is_resource($result));
    }

    public function testDenoiseImage() {
        $result = $this->processor->denoiseImage($this->testImagePath, 10);
        $this->assertNotFalse($result);
        $this->assertTrue(is_resource($result));
    }

    public function testSharpenImage() {
        $result = $this->processor->sharpenImage($this->testImagePath, 1.0);
        $this->assertNotFalse($result);
        $this->assertTrue(is_resource($result));
    }

    public function testEnhanceContrast() {
        $result = $this->processor->enhanceContrast($this->testImagePath, 2.0);
        $this->assertNotFalse($result);
        $this->assertTrue(is_resource($result));
    }

    public function testCorrectColors() {
        $result = $this->processor->correctColors($this->testImagePath, 1.2);
        $this->assertNotFalse($result);
        $this->assertTrue(is_resource($result));
    }

    private function createTestImage() {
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

    protected function tearDown(): void {
        if (file_exists($this->testImagePath)) {
            unlink($this->testImagePath);
        }
    }
}
?>

<?php
// File: tests/ValidatorTest.php
<?php
use PHPUnit\Framework\TestCase;
use App\Core\Validator;

class ValidatorTest extends TestCase {
    private $validator;

    protected function setUp(): void {
        $this->validator = new Validator();
    }

    public function testValidImageUpload() {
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

    public function testInvalidImageSize() {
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

    public function testInvalidFileFormat() {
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

    private function createTestImage($path) {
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
?>

# File: phpunit.xml

<?xml version="1.0" encoding="UTF-8"?>

<phpunit bootstrap="vendor/autoload.php"
         colors="true"
         verbose="true"
         stopOnFailure="false">
<testsuites>
<testsuite name="Unit Tests">
<directory>tests</directory>
</testsuite>
</testsuites>

    <filter>
        <whitelist>
            <directory suffix=".php">app</directory>
        </whitelist>
    </filter>

    <php>
        <env name="APP_ENV" value="testing"/>
    </php>

</phpunit>

# File: INSTALLATION.md

# Installation Guide

## System Requirements

- PHP 8.1 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Apache 2.4+ or Nginx 1.18+
- Composer
- Git

## Step-by-Step Installation

### 1. Server Setup

#### Apache Configuration

```apache
<VirtualHost *:80>
    ServerName your-domain.com
    DocumentRoot /path/to/project/public

    <Directory /path/to/project/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/image-enhancement-error.log
    CustomLog ${APACHE_LOG_DIR}/image-enhancement-access.log combined
</VirtualHost>
```

#### Nginx Configuration

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/project/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### 2. PHP Extensions

Install required PHP extensions:

```bash
# Ubuntu/Debian
sudo apt-get install php8.1-gd php8.1-pdo php8.1-mysql php8.1-mbstring php8.1-xml

# CentOS/RHEL
sudo yum install php-gd php-pdo php-mysql php-mbstring php-xml

# For OpenCV (optional)
sudo apt-get install php-opencv
```

### 3. Database Setup

```sql
-- Create database
CREATE DATABASE image_enhancement CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user (optional)
CREATE USER 'img_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON image_enhancement.* TO 'img_user'@'localhost';
FLUSH PRIVILEGES;

-- Import schema
mysql -u root -p image_enhancement < database/schema.sql
```

### 4. Application Setup

```bash
# Clone repository
git clone <repository-url> image-enhancement
cd image-enhancement

# Install dependencies
composer install --optimize-autoloader

# Set permissions
sudo chown -R www-data:www-data .
sudo chmod -R 755 public/uploads/
sudo chmod -R 755 storage/
sudo chmod -R 644 config/
```

### 5. Configuration

Update `config/database.php`:

```php
return [
    'host' => 'localhost',
    'dbname' => 'image_enhancement',
    'username' => 'img_user',
    'password' => 'secure_password',
    // ... other settings
];
```

### 6. OpenCV Installation (Optional)

For advanced image processing features:

#### From Package Manager

```bash
# Ubuntu/Debian
sudo apt-get install php-opencv

# Enable extension
echo "extension=opencv.so" >> /etc/php/8.1/apache2/php.ini
```

#### From Source

```bash
# Install OpenCV
sudo apt-get install libopencv-dev

# Clone PHP OpenCV extension
git clone https://github.com/php-opencv/php-opencv.git
cd php-opencv

# Build extension
phpize
./configure
make
sudo make install

# Enable extension
echo "extension=opencv.so" >> /etc/php/8.1/apache2/php.ini
```

### 7. Testing Installation

```bash
# Run unit tests
composer test

# Test web interface
curl -I http://your-domain.com
```

### 8. Production Optimizations

#### PHP Configuration (php.ini)

```ini
; Increase memory limit for large images
memory_limit = 512M

; Increase upload limits
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 300

; Enable OPcache
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=4000
```

#### Security Headers

```apache
# Add to .htaccess
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
```

## Troubleshooting

### Common Issues

1. **Upload failures**

   - Check directory permissions
   - Verify PHP upload limits
   - Check available disk space

2. **Processing errors**

   - Verify GD extension is installed
   - Check memory limits
   - Review error logs

3. **Database connection errors**
   - Verify credentials in config
   - Check MySQL service status
   - Confirm database exists

### Log Files

- Application logs: `storage/logs/`
- Apache logs: `/var/log/apache2/`
- PHP errors: Check `error_log` setting

## Performance Monitoring

### Monitoring Tools

1. **New Relic** for application performance
2. **Prometheus + Grafana** for system metrics
3. **ELK Stack** for log analysis

### Key Metrics

- Image processing time
- Memory usage during processing
- Upload success/failure rates
- Database query performance

## Backup Strategy

### Database Backup

```bash
# Daily backup
mysqldump -u root -p image_enhancement > backup_$(date +%Y%m%d).sql

# Automated backup script
#!/bin/bash
BACKUP_DIR="/backups/mysql"
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u root -p image_enhancement | gzip > "$BACKUP_DIR/image_enhancement_$DATE.sql.gz"
find $BACKUP_DIR -name "*.sql.gz" -mtime +7 -delete
```

### File Backup

```bash
# Backup uploaded images
rsync -av public/uploads/ /backups/uploads/

# Full application backup
tar -czf app_backup_$(date +%Y%m%d).tar.gz \
    --exclude=vendor \
    --exclude=node_modules \
    --exclude=storage/logs \
    .
```

## Security Checklist

- [ ] Updated all dependencies
- [ ] Configured proper file permissions
- [ ] Enabled HTTPS with valid certificate
- [ ] Set secure headers
- [ ] Configured firewall rules
- [ ] Regular security updates
- [ ] Monitor for vulnerabilities
- [ ] Backup verification

## Support

For technical support:

- Check documentation in `/docs` directory
- Review error logs
- Submit issues on repository
- Contact system administrator
