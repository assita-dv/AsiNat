<?php
$title = "Recettes liées — " . htmlspecialchars($patho['titre']);
ob_start();
?>
<div class="container py-4">
  <h1 class="h4 mb-3"><?= htmlspecialchars($title) ?></h1>

  <div class="mb-3">
    <a class="btn btn-outline-secondary btn-sm" href="index.php?r=admin_pathologies_edit&slug=<?= urlencode($patho['slug']) ?>">← Retour fiche</a>
  </div>

  <form method="post" action="index.php?r=admin_pathologies_recettes_save&slug=<?= urlencode($patho['slug']) ?>">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr><th style="width:70px;">Lier</th><th>Titre</th><th>Slug</th><th>Description</th></tr>
        </thead>
        <tbody>
        <?php foreach ($recettes as $r): ?>
          <tr>
            <td>
              <input type="checkbox" name="recettes[]" value="<?= (int)$r['id_recette'] ?>" <?= !empty($r['linked']) ? 'checked' : '' ?>>
            </td>
            <td><strong><?= htmlspecialchars($r['titre']) ?></strong></td>
            <td><?= htmlspecialchars($r['slug']) ?></td>
            <td class="small text-muted"><?= htmlspecialchars($r['description'] ?? '') ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <button class="btn btn-success">Enregistrer les liens</button>
    <a class="btn btn-outline-secondary ms-2" href="index.php?r=admin_pathologies">Annuler</a>
  </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout_admin.php';
