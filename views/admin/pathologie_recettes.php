<?php
/* views/admin/pathologie_recettes.php */
/** Variables attendues :
 *  - $patho : ['id','titre','slug',...]
 *  - $recettes : liste de [
 *        'id_recette','titre','slug','description','linked' (0/1)
 *    ]
 */
$title = "Recettes liées — " . htmlspecialchars($patho['titre']);
ob_start();
?>
<div class="container my-4">
  <h1 class="h4 mb-3">Recettes liées — <?= htmlspecialchars($patho['titre']) ?></h1>

  <div class="mb-3">
    <a class="btn btn-secondary btn-sm" href="index.php?r=admin_pathologies">← Retour à la liste</a>
    <a class="btn btn-outline-primary btn-sm" href="index.php?r=admin_pathologies_edit&slug=<?= urlencode($patho['slug']) ?>">Éditer la pathologie</a>
  </div>

  <form method="post" action="index.php?r=admin_pathologies_recettes_save&slug=<?= urlencode($patho['slug']) ?>">
    <div class="list-group">
      <?php foreach ($recettes as $r): ?>
        <label class="list-group-item d-flex align-items-center gap-3">
          <input type="checkbox"
                 name="recettes[]"
                 value="<?= (int)$r['id_recette'] ?>"
                 <?= !empty($r['linked']) ? 'checked' : '' ?>>
          <div>
            <div class="fw-semibold"><?= htmlspecialchars($r['titre']) ?></div>
            <small class="text-muted"><?= htmlspecialchars($r['slug']) ?></small>
            <?php if (!empty($r['description'])): ?>
              <div class="small text-muted mt-1">
                <?= nl2br(htmlspecialchars(mb_strimwidth($r['description'], 0, 200, '…'))) ?>
              </div>
            <?php endif; ?>
          </div>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="mt-3 d-flex gap-2">
      <button type="submit" class="btn btn-success">Enregistrer</button>
      <a class="btn btn-outline-secondary" href="index.php?r=admin_pathologies">Annuler</a>
    </div>
  </form>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
