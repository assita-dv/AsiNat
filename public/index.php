<?php
// public/index.php

ini_set('display_errors', 1);
error_reporting(E_ALL);
echo "<!-- r=" . htmlspecialchars($_GET['r'] ?? 'home') . " -->";

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/parameters.php'; // getPDO()
require_once __DIR__ . '/../src/Controller/AdminPathologieController.php';
require_once __DIR__ . '/../src/Security/Auth.php';
/*
require_once __DIR__ . '/../src/Repository/PathologieRepository.php';
require_once __DIR__ . '/../src/Controller/HomeController.php';
require_once __DIR__ . '/../src/Controller/PathologieController.php';
require_once __DIR__ . '/../src/Controller/BoutiqueController.php';
require_once __DIR__ . '/../src/Controller/AuthController.php';
require_once __DIR__ . '/../src/Controller/AdminPathologieController.php';

use App\Repository\PathologieRepository;
use App\Controller\HomeController;
use App\Controller\PathologieController;
use App\Controller\BoutiqueController;        // <-- ajoute ce use
use App\Controller\AuthController;
use App\Controller\AdminPathologieController;
$pdo  = getPDO();
$repo = new PathologieRepository($pdo);

// 2) Contrôleurs
$home     = new HomeController();
$patho    = new PathologieController($repo);
$boutique = new BoutiqueController($pdo);   
*/

use App\Repository\PathologieRepository;
use App\Controller\HomeController;
use App\Controller\PathologieController;
use App\Controller\BoutiqueController;
use App\Controller\AuthController;
use App\Controller\AdminPathologieController;
if (!class_exists(\App\Controller\AdminPathologieController::class)) {
    die('Autoload KO: AdminPathologieController introuvable');
}

// 1) Services
  // <-- passer $pdo (pas $db)
$pdo  = getPDO();
$repo = new PathologieRepository($pdo);

$home       = new HomeController();
$patho      = new PathologieController($repo);
$boutique   = new BoutiqueController($pdo);
$auth       = new AuthController($pdo);
$adminPatho = new AdminPathologieController($repo);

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

} elseif ($r === 'admin_login' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $auth->showLogin();

} elseif ($r === 'admin_login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth->login();

} elseif ($r === 'admin_logout') {
    $auth->logout();

} elseif ($r === 'admin_pathologies') {
    $adminPatho->index();

} elseif ($r === 'admin_pathologies_create' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $adminPatho->create();

} elseif ($r === 'admin_pathologies_store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminPatho->store();

} elseif ($r === 'admin_pathologies_edit' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $adminPatho->edit();

} elseif ($r === 'admin_pathologies_update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminPatho->update();

} elseif ($r === 'admin_pathologies_delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminPatho->delete();

} elseif ($r === 'admin_pathologies_create' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $adminPatho->create();

} elseif ($r === 'admin_pathologies_store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminPatho->store();

} elseif ($r === 'admin_pathologies_edit' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $adminPatho->edit();

} elseif ($r === 'admin_pathologies_update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminPatho->update();

} elseif ($r === 'admin_pathologies_delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminPatho->delete();
}// Aliments liés à une pathologie
 elseif ($r === 'admin_pathologies_aliments' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $adminPatho->aliments(); // page avec le tableau
} elseif ($r === 'admin_pathologies_aliments_save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminPatho->saveAliments(); // traite le formulaire

// Recettes liées à une pathologie
} elseif ($r === 'admin_pathologies_recettes' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $adminPatho->recettes();
} elseif ($r === 'admin_pathologies_recettes_save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminPatho->saveRecettes();
}else {
    http_response_code(404);
    require __DIR__ . '/../views/404.php';
}