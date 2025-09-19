<?php
use App\Controller\AuthController;
use App\Controller\AdminPathologieController;

return [
    // Connexion
    'admin_login' => [
        ['GET',  fn($c) => (new AuthController($c->pdo()))->showLogin()],
        ['POST', fn($c) => (new AuthController($c->pdo()))->login()],
    ],
    'admin_logout' => [
        ['GET', fn($c) => (new AuthController($c->pdo()))->logout()],
    ],

    // Admin pathologies (liste)
    'admin_pathologies' => [
        ['GET', fn($c) => (new AdminPathologieController($c->pdo()))->index()],
    ],

    // … (tu ajouteras create/store/edit/update/delete ensuite)
];

// [METHOD, PATH, "Controller@action"]
return [
    ['GET', '/',                 'HomeController@index'],
    ['GET', '/pathologies',      'PathologieController@list'],
    // plus tard: ['GET','/pathologie/{slug}','PathologieController@show']
];
