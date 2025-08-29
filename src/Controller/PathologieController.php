<?php
namespace App\Controller;

use App\Repository\PathologieRepository;

class PathologieController {
    public function __construct(private PathologieRepository $repo) {}

    // appelle cette action pour ?r=pathologies
    public function index(): void {
        $pathologies = $this->repo->findAll();
        require __DIR__ . '/../../views/pathologie/list.php';
    }
}
