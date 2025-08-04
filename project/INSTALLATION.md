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
