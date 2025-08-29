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

/*
<?php
// src/Controller/HomeController.php
namespace App\Controller;

class HomeController {
    public function index(): void {
        header('Location: /AsiNat/public/pathologies'); // adapte si ton dossier diffère
        exit;
    }
}*/