<?php
// File: config/opencv.php

return [
    'max_image_size' => 50 * 1024 * 1024, // 50MB
    'allowed_formats' => ['jpeg', 'jpg', 'png', 'tiff', 'bmp'],
    'max_dimensions' => ['width' => 8000, 'height' => 8000],
    'algorithms' => [
        'super_resolution' => ['scale_factor' => [2, 3, 4]],
        'denoise' => ['strength' => [5, 10, 15, 20]],
        'sharpen' => ['amount' => [0.5, 1.0, 1.5, 2.0]],
        'contrast' => ['clip_limit' => [1.0, 2.0, 3.0, 4.0]],
        'color_correction' => ['gamma' => [0.5, 1.0, 1.5, 2.0]]
    ]
];
