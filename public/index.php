<?php
// public/index.php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/parameters.php'; // getPDO()

require_once __DIR__ . '/../src/Repository/PathologieRepository.php';
require_once __DIR__ . '/../src/Controller/HomeController.php';
require_once __DIR__ . '/../src/Controller/PathologieController.php';
require_once __DIR__ . '/../src/Controller/BoutiqueController.php';

use App\Repository\PathologieRepository;
use App\Controller\HomeController;
use App\Controller\PathologieController;
use App\Controller\BoutiqueController;        // <-- ajoute ce use

// 1) Services
$pdo  = getPDO();
$repo = new PathologieRepository($pdo);

// 2) Contrôleurs
$home     = new HomeController();
$patho    = new PathologieController($repo);
$boutique = new BoutiqueController($pdo);     // <-- passer $pdo (pas $db)

// 3) Mini-router
$r = trim($_GET['r'] ?? 'home');

if ($r === '' || $r === 'home') {
    $home->index();

} elseif ($r === 'pathologies') {
    $patho->index();

} elseif ($r === 'pathologie') {
    $patho->show();

} elseif ($r === 'boutique') {
    $boutique->index();

} else {
    http_response_code(404);
    require __DIR__ . '/../views/404.php';
}
