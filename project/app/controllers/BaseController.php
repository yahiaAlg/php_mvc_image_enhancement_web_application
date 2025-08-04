<?php
// File: app/controllers/BaseController.php

namespace App\Controllers;

class BaseController
{
    protected function view($view, $data = [])
    {
        extract($data);

        ob_start();
        include APP_PATH . "/views/{$view}.php";
        $content = ob_get_clean();

        include APP_PATH . '/views/layouts/main.php';
    }

    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect($url)
    {
        header("Location: {$url}");
        exit;
    }
}
