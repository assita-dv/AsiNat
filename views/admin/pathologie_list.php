
<?php
$title = "Pathologies (Admin)";
ob_start();
?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Pathologies</h1>
    <a class="btn btn-success" href="index.php?r=admin_pathologies_create">+ Nouvelle</a>
  </div>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead><tr><th>Titre</th><th>Slug</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php foreach ($pathologies as $p): ?>
        <tr>
        
          <?php
$__titre = $p['titre'] 
        ?? $p['nom'] 
        ?? $p['titre_pathologie'] 
        ?? $p['libelle'] 
        ?? '';
?>
<td><?= htmlspecialchars((string) $__titre) ?></td>

          <td><code><?= htmlspecialchars($p['slug']) ?></code></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="index.php?r=admin_pathologies_edit&slug=<?= urlencode($p['slug']) ?>">Éditer</a>
            <form action="index.php?r=admin_pathologies_delete&slug=<?= urlencode($p['slug']) ?>" method="post" class="d-inline" onsubmit="return confirm('Supprimer ?');">
              <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
$content = ob_get_clean();
//require __DIR__ . '/../layout.php';
require __DIR__ . '/layout_admin.php';
