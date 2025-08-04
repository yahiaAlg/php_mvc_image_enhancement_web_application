# Create the main directories
mkdir -p project-root/config
mkdir -p project-root/app/controllers
mkdir -p project-root/app/models
mkdir -p project-root/app/views/layouts
mkdir -p project-root/app/views/home
mkdir -p project-root/app/views/image
mkdir -p project-root/app/views/errors
mkdir -p project-root/app/core
mkdir -p project-root/public/assets/css
mkdir -p project-root/public/assets/js
mkdir -p project-root/public/assets/images
mkdir -p project-root/public/uploads/original
mkdir -p project-root/public/uploads/enhanced
mkdir -p project-root/vendor
mkdir -p project-root/storage/logs

# Create config files
touch project-root/config/database.php
touch project-root/config/app.php
touch project-root/config/opencv.php

# Create controller files
touch project-root/app/controllers/BaseController.php
touch project-root/app/controllers/HomeController.php
touch project-root/app/controllers/ImageController.php
touch project-root/app/controllers/ApiController.php

# Create model files
touch project-root/app/models/BaseModel.php
touch project-root/app/models/Image.php
touch project-root/app/models/ProcessingHistory.php
touch project-root/app/models/User.php

# Create view files
touch project-root/app/views/layouts/header.php
touch project-root/app/views/layouts/footer.php
touch project-root/app/views/layouts/main.php
touch project-root/app/views/home/index.php
touch project-root/app/views/image/upload.php
touch project-root/app/views/image/enhance.php
touch project-root/app/views/image/result.php
touch project-root/app/views/image/gallery.php
touch project-root/app/views/errors/404.php
touch project-root/app/views/errors/500.php

# Create core files
touch project-root/app/core/Router.php
touch project-root/app/core/Database.php
touch project-root/app/core/ImageProcessor.php
touch project-root/app/core/Validator.php

# Create public files
touch project-root/public/index.php
touch project-root/public/.htaccess

# Create asset files
touch project-root/public/assets/css/style.css
touch project-root/public/assets/js/app.js

# Create project files
touch project-root/composer.json
touch project-root/README.md
