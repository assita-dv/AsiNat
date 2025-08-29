<?php
// public/index.php


require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/parameters.php';
require __DIR__ . '/../config/routes.php';
require __DIR__ . '/../src/Routing/Router.php';
require __DIR__ . '/../src/Repository/PathologieRepository.php';
require __DIR__ . '/../src/Controller/PathologieController.php';
require __DIR__ . '/../src/Controller/HomeController.php';

use App\Routing\Router;
use App\Repository\PathologieRepository;
use App\Controller\PathologieController;
use App\Controller\HomeController;



// 1) Services
$pdo  = getPDO();
$repo = new PathologieRepository($pdo);

// 2) Contrôleurs
/*$home  = new HomeController();
$patho = new PathologieController($repo);

 3) Mini-router via ?r=
$r = trim($_GET['r'] ?? '/', '/');

if ($r === '' || $r === 'home') {
    $home->index();
} elseif ($r === 'pathologies') {
    $patho->index();                 // <-- l’action s’appelle index()
} elseif (preg_match('#^pathologie/(.+)$#', $r, $m)) {
    $patho->show($m[1]);             // <-- affiche une pathologie par slug
} else {
    http_response_code(404);
    echo "404 Not Found";
}
*/

// ...
$home  = new HomeController();
$patho = new PathologieController($repo);

$r = trim($_GET['r'] ?? '/', '/');
if ($r === '' || $r === 'home') {
    $home->index();
} elseif ($r === 'pathologies') {
    $patho->index();   // ← assure-toi que c’est bien index()
} else {
    http_response_code(404);
    echo "404 Not Found";
}

/*
try {
    // On lance une requête simple
    $stmt = $pdo->query("SELECT * FROM aliments LIMIT 5");
    $rows = $stmt->fetchAll();

    echo "<h2>Connexion réussie ✅</h2>";
    echo "<pre>";
    print_r($rows);
    echo "</pre>";

} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage();
}






require __DIR__ . '/../config/parameters.php';
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/Routing/Router.php';
require __DIR__ . '/../src/Controller/HomeController.php';
require __DIR__ . '/../src/Repository/PathologieRepository.php';
require __DIR__ . '/../src/Controller/PathologieController.php';

use App\Routing\Router;
use App\Controller\HomeController;
use App\Repository\PathologieRepository;
use App\Controller\PathologieController;

$pdo    = getPDO();
$router = new Router();

// charge routes
$routes = require __DIR__ . '/../config/routes.php';
foreach ($routes as [$method, $path, $handler]) {
    $router->add($method, $path, $handler);
}

// dispatch
$handler = $router->match($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
if (!$handler) { http_response_code(404); echo "404 non trouvé"; exit; }

[$ctrl, $action] = explode('@', $handler, 2);

switch ($ctrl) {
    case 'HomeController':
        $controller = new HomeController();
        break;
    case 'PathologieController':
        $controller = new PathologieController(new PathologieRepository($pdo));
        break;
    default:
        http_response_code(500); echo "Contrôleur inconnu"; exit;
}

if (!method_exists($controller, $action)) { http_response_code(500); echo "Action inconnue"; exit; }
$controller->$action();
*/