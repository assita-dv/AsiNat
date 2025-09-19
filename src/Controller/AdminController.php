<?php
namespace App\Controller;

use App\Security\Auth;

class AdminController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $title = "Tableau de bord";
        ob_start();
        ?>
        <div class="container py-4">
          <h1 class="h4 mb-3">Espace administrateur</h1>
          <p class="text-muted">Utilise le menu Admin pour gérer le contenu.</p>
        </div>
        <?php
        $content = ob_get_clean();
        require __DIR__ . '/../../views/layout.php';
    }
}
