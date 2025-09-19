<?php
$title = "Aliments liés — " . htmlspecialchars($patho['titre']);
ob_start();
?>
<div class="container py-4">
  <h1 class="h4 mb-3"><?= htmlspecialchars($title) ?></h1>

  <div class="mb-3">
    <a class="btn btn-outline-secondary btn-sm" href="index.php?r=admin_pathologies_edit&slug=<?= urlencode($patho['slug']) ?>">← Retour fiche</a>
  </div>

  <form method="post" action="index.php?r=admin_pathologies_aliments_save&slug=<?= urlencode($patho['slug']) ?>">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Aliment</th>
            <th style="width:160px;">Statut</th>
            <th style="width:120px;">Impact</th>
            <th>Raison</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($aliments as $a): ?>
          <tr>
            <td>
              <strong><?= htmlspecialchars($a['nom']) ?></strong>
              <?php if (!empty($a['image'])): ?>
                <div><img src="<?= htmlspecialchars($a['image']) ?>" alt="" style="height:28px"></div>
              <?php endif; ?>
              <div class="text-muted small"><?= htmlspecialchars($a['description_courte'] ?? '') ?></div>
            </td>
            <td>
              <select name="statut[<?= (int)$a['id_aliment'] ?>]" class="form-select form-select-sm">
                <?php
                  $val = $a['statut'] ?? '';
                  $opts = ['', 'a_privilegier', 'a_eviter', 'ok', 'no'];
                  $labels = ['—', 'À privilégier', 'À éviter', 'OK', 'Non recommandé'];
                  foreach ($opts as $i => $opt) {
                    $sel = ($val === $opt) ? 'selected' : '';
                    echo "<option value=\"$opt\" $sel>{$labels[$i]}</option>";
                  }
                ?>
              </select>
            </td>
            <td>
              <input type="number" name="impact[<?= (int)$a['id_aliment'] ?>]" class="form-control form-control-sm"
                     value="<?= htmlspecialchars((string)($a['impact_score'] ?? '')) ?>" placeholder="ex. 10">
            </td>
            <td>
              <input type="text" name="raison[<?= (int)$a['id_aliment'] ?>]" class="form-control form-control-sm"
                     value="<?= htmlspecialchars($a['raison'] ?? '') ?>">
            </td>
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
