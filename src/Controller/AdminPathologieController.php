<?php

namespace App\Controller;

use App\Security\Auth;
use App\Repository\PathologieRepository;

class AdminPathologieController
{
    private PathologieRepository $repo;

    public function __construct(PathologieRepository $repo)
    {
        $this->repo = $repo;
    }

    // GET ?r=admin_pathologies
    public function index(): void
    {
        Auth::requireAdmin();
        // version admin (alias titre/description) pour les vues admin
        $pathologies = $this->repo->findAllForAdmin();
        require __DIR__ . '/../../views/admin/pathologie_list.php';
    }

    // GET ?r=admin_pathologies_create
    public function create(): void
    {
        Auth::requireAdmin();
        $mode  = 'create';
        $patho = ['titre' => '', 'slug' => '', 'description' => '', 'image' => ''];
        require __DIR__ . '/../../views/admin/pathologie_form.php';
    }

    // POST ?r=admin_pathologies_store
    public function store(): void
    {
        Auth::requireAdmin();

        $data = [
            'titre'       => trim($_POST['titre'] ?? ''),
            'slug'        => trim($_POST['slug'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'image'       => trim($_POST['image'] ?? ''),
        ];

        // slug propre (au cas où)
        $data['slug'] = strtolower(trim(preg_replace('~[^a-z0-9]+~i', '-', $data['slug']), '-'));

        // mini validation
        if ($data['titre'] === '' || $data['slug'] === '') {
            $mode  = 'create';
            $patho = $data;
            $error = "Titre et slug sont obligatoires.";
            require __DIR__ . '/../../views/admin/pathologie_form.php';
            return;
        }

        $this->repo->insert($data);
        header('Location: index.php?r=admin_pathologies'); exit;
    }

    // GET ?r=admin_pathologies_edit&slug=xxx
    public function edit(): void
    {
        Auth::requireAdmin();
        $slug  = $_GET['slug'] ?? '';
        // version admin (alias titre/description)
        $patho = $this->repo->findBySlugForAdmin($slug);
        if (!$patho) { http_response_code(404); require __DIR__ . '/../../views/404.php'; return; }
        $mode = 'edit';
        require __DIR__ . '/../../views/admin/pathologie_form.php';
    }

    // POST ?r=admin_pathologies_update&slug=xxx
    public function update(): void
    {
        Auth::requireAdmin();
        $slug = $_GET['slug'] ?? '';

        $data = [
            'titre'       => trim($_POST['titre'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'image'       => trim($_POST['image'] ?? ''),
        ];

        if ($data['titre'] === '') {
            $patho = $this->repo->findBySlugForAdmin($slug);
            $mode  = 'edit';
            $error = "Le titre est obligatoire.";
            require __DIR__ . '/../../views/admin/pathologie_form.php';
            return;
        }

        $this->repo->updateBySlug($slug, $data);
        header('Location: index.php?r=admin_pathologies'); exit;
    }

    // POST ?r=admin_pathologies_delete&slug=xxx
    public function delete(): void
    {
        Auth::requireAdmin();
        $slug = $_GET['slug'] ?? '';
        if ($slug !== '') {
            $this->repo->deleteBySlug($slug);
        }
        header('Location: index.php?r=admin_pathologies'); exit;
    }

    /* ===========================
       NOUVELLES ACTIONS ASSOCIATIONS
       =========================== */

    // GET ?r=admin_pathologies_aliments&slug=xxx
    public function aliments(): void
    {
        Auth::requireAdmin();
        $slug  = $_GET['slug'] ?? '';
        $patho = $this->repo->findBySlugForAdmin($slug);
        if (!$patho) { http_response_code(404); require __DIR__ . '/../../views/404.php'; return; }

        // Tous les aliments + éventuel lien pour cette pathologie
        $aliments = $this->repo->getAllAlimentsWithLink((int)$patho['id']);
        require __DIR__ . '/../../views/admin/pathologie_aliments.php';
    }

    // POST ?r=admin_pathologies_aliments_save&slug=xxx
    public function saveAliments(): void
    {
        Auth::requireAdmin();
        $slug  = $_GET['slug'] ?? '';
        $patho = $this->repo->findBySlugForAdmin($slug);
        if (!$patho) { http_response_code(404); require __DIR__ . '/../../views/404.php'; return; }

        // Le formulaire enverra : statut[id_aliment], impact[id_aliment], raison[id_aliment]
        $statuts = $_POST['statut'] ?? [];
        $impacts = $_POST['impact'] ?? [];
        $raisons = $_POST['raison'] ?? [];

        foreach ($statuts as $idAliment => $statut) {
            $statut = trim($statut);
            $impact = isset($impacts[$idAliment]) ? (int)$impacts[$idAliment] : null;
            $raison = trim($raisons[$idAliment] ?? '');

            if ($statut === '') {
                // supprimer le lien si existant
                $this->repo->unlinkAliment((int)$patho['id'], (int)$idAliment);
            } else {
                // upsert
                $this->repo->linkAliment((int)$patho['id'], (int)$idAliment, $statut, $impact, $raison);
            }
        }

        header('Location: index.php?r=admin_pathologies_aliments&slug=' . urlencode($slug)); exit;
    }

    // GET ?r=admin_pathologies_recettes&slug=xxx
    public function recettes(): void
    {
        Auth::requireAdmin();
        $slug  = $_GET['slug'] ?? '';
        $patho = $this->repo->findBySlugForAdmin($slug);
        if (!$patho) { http_response_code(404); require __DIR__ . '/../../views/404.php'; return; }

        $recettes = $this->repo->getAllRecettesWithLink((int)$patho['id']);
        require __DIR__ . '/../../views/admin/pathologie_recettes.php';
    }

    // POST ?r=admin_pathologies_recettes_save&slug=xxx
    public function saveRecettes(): void
    {
        Auth::requireAdmin();
        $slug  = $_GET['slug'] ?? '';
        $patho = $this->repo->findBySlugForAdmin($slug);
        if (!$patho) { http_response_code(404); require __DIR__ . '/../../views/404.php'; return; }

        // liste des id_recette cochés
        $checked = array_map('intval', $_POST['recettes'] ?? []);

        $this->repo->replaceRecettesLinks((int)$patho['id'], $checked);

        header('Location: index.php?r=admin_pathologies_recettes&slug=' . urlencode($slug)); exit;
    }
}

