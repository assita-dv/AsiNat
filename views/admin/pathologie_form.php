

<?php
$title = ($mode === 'edit') ? "Modifier une pathologie" : "Créer une pathologie";
ob_start();
?>
<div class="container py-4" style="max-width:720px;">
  <h1 class="h4 mb-3"><?= htmlspecialchars($title) ?></h1>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" action="index.php?r=<?= ($mode==='edit')
        ? 'admin_pathologies_update&slug='.urlencode($patho['slug'])
        : 'admin_pathologies_store' ?>">

    <div class="mb-3">
      <label class="form-label">Titre</label>
      <input type="text" name="titre" class="form-control"
             value="<?= htmlspecialchars($patho['titre'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Slug</label>
      <input type="text" name="slug" class="form-control"
             value="<?= htmlspecialchars($patho['slug'] ?? '') ?>"
             <?= ($mode==='edit' ? 'readonly' : '') ?>>
      <div class="form-text">Ex : diabete-type-2</div>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" rows="6" class="form-control"><?= htmlspecialchars($patho['description'] ?? '') ?></textarea>
    </div>
<div class="mb-3">
  <label class="form-label">Image (URL)</label>
  <input type="text" name="image" class="form-control"
         value="<?= htmlspecialchars($patho['image'] ?? '') ?>">
  <div class="form-text">Ex : assets/images/pathologies/diabete-type-2.svg.png</div>
</div>

<div class="mb-3">
  <label class="form-label">Introduction (longue)</label>
  <textarea name="description" rows="8" class="form-control"><?= htmlspecialchars($patho['description'] ?? '') ?></textarea>
</div>
<div class="mb-3">
  <a class="btn btn-outline-secondary btn-sm" href="index.php?r=admin_pathologies">← Liste</a>
  <?php if ($mode === 'edit'): ?>
    <a class="btn btn-outline-primary btn-sm" href="index.php?r=admin_pathologies_aliments&slug=<?= urlencode($patho['slug']) ?>">Aliments</a>
    <a class="btn btn-outline-primary btn-sm" href="index.php?r=admin_pathologies_recettes&slug=<?= urlencode($patho['slug']) ?>">Recettes</a>
  <?php endif; ?>
</div>

    <button class="btn btn-success">Enregistrer</button>
    <a class="btn btn-outline-secondary ms-2" href="index.php?r=admin_pathologies">Annuler</a>
  </form>
</div>
<?php
$content = ob_get_clean();
//require __DIR__ . '/../layout.php';
require __DIR__ . '/layout_admin.php';

