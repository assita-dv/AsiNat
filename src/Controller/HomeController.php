<?php

namespace App\Controller;

class HomeController
{
    public function index(): void
    {
        $title = "Bienvenue sur AsiNat";
        require __DIR__ . '/../../views/home.php';
    }
}

