<?php
// File: public/index.php

require_once '../vendor/autoload.php';
require_once '../config/app.php';

use App\Core\Router;

$router = new Router();

// Define routes
$router->get('/', 'HomeController@index');
$router->get('/upload', 'ImageController@upload');
$router->post('/upload', 'ImageController@handleUpload');
$router->get('/enhance/{id}', 'ImageController@enhance');
$router->post('/enhance/{id}', 'ImageController@processEnhancement');
$router->get('/result/{id}', 'ImageController@result');
$router->get('/gallery', 'ImageController@gallery');
$router->get('/api/images', 'ApiController@getImages');
$router->post('/api/process', 'ApiController@processImage');

$router->dispatch();
