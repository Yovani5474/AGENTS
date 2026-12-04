<?php

namespace App\Controllers;

class HomeController
{
    public function index()
    {
        // Página de inicio pública
        require __DIR__ . '/../Views/home.php';
    }
}
