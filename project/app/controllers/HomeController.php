<?php
// File: app/controllers/HomeController.php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index()
    {
        $this->view('home/index', [
            'title' => 'Image Enhancement - Home'
        ]);
    }
}
