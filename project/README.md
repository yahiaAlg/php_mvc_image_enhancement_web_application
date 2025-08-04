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
