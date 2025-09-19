<?php

namespace App\Controller;

use App\Repository\PathologieRepository;

class PathologieController
{
    public function __construct(private PathologieRepository $repo) {}

    // appelle cette action pour ?r=pathologies
    public function index(): void
    {
        $pathologies = $this->repo->findAll();
        require __DIR__ . '/../../views/pathologie/list.php';
    }

    // appelle cette action pour ?r=pathologie&slug=xxx
    public function show(): void
    {
        $slug = $_GET['slug'] ?? '';
        if ($slug === '') {
            http_response_code(400);
            echo 'Slug manquant.';
            return;
        }

        $patho = $this->repo->findBySlug($slug);
        if (!$patho) {
            http_response_code(404);
            require __DIR__ . '/../../views/404.php';
            return;
        }

        // Récup données liées
      
        $alimentsOK = $this->repo->findAliments((int)$patho['id_pathologie'], 'ok');
        $alimentsNO = $this->repo->findAliments((int)$patho['id_pathologie'], 'no');
        $alimentsOk = $this->repo->findAliments((int)$patho['id_pathologie'], 'a_privilegier');
        $alimentsNo = $this->repo->findAliments((int)$patho['id_pathologie'], 'a_eviter');

        $recettes   = $this->repo->findRecettes((int)$patho['id_pathologie']);

        $remedes    = $this->repo->findRemedes((int)$patho['id_pathologie']);

        // Nom attendu par la vue
        $pathologie = $patho;

        require __DIR__ . '/../../views/pathologie/show.php';
    }
}

