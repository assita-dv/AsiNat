
<?php
// Si la vue est ouverte directement sans contrôleur, on redirige proprement (URL relative => marche partout)
if (!isset($pathologies) || !is_array($pathologies)) {
    header('Location: index.php?r=pathologies');
    exit;
}

ob_start();
?>

<h1 class="mb-1">Pathologies disponibles</h1>
<p class="text-muted mb-4">Choisis une pathologie pour voir les aliments conseillés/à éviter, recettes et conseils.</p>

<?php if (empty($pathologies)): ?>
  <div class="alert alert-warning">Aucune pathologie pour le moment.</div>
<?php else: ?>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 g-md-4">
  <?php foreach ($pathologies as $p): ?>
    <?php
      // 1) On prépare le chemin relatif venu de la BDD (ex: assets/images/pathologies/xxx.svg.png)
      $imgRel = isset($p['image']) ? trim($p['image']) : '';

      // 2) Base FS pour vérifier l’existence (depuis /views/… on remonte jusqu’à /public)
      $publicFs = __DIR__ . '/../../public/';
      $imgWeb   = ''; // ce qu’on mettra dans <img src="...">

      // 3) Stratégie de fallback
      //    a) chemin BDD si valide
      if ($imgRel) {
          $fs = $publicFs . ltrim($imgRel, '/');
          if (is_file($fs)) {
              $imgWeb = $imgRel;
          }
      }

      //    b) sinon on tente par slug (priorité au .svg.png car tes fichiers sont ainsi nommés)
      if (!$imgWeb) {
          $try = 'assets/images/pathologies/' . $p['slug'] . '.svg.png';
          if (is_file($publicFs . $try)) {
              $imgWeb = $try;
          }
      }
      if (!$imgWeb) {
          $try = 'assets/images/pathologies/' . $p['slug'] . '.svg';
          if (is_file($publicFs . $try)) {
              $imgWeb = $try;
          }
      }

      //    c) sinon image par défaut
      if (!$imgWeb) {
          $imgWeb = 'assets/images/pathologies/_default.png';
      }
    ?>

    
    <div class="col">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body text-center">
          <div class="icon-badge mb-3">
            <img class="icon-img mx-auto"
                 src="<?= htmlspecialchars($imgWeb) ?>"
                 alt="<?= htmlspecialchars($p['nom']) ?>">
          </div>

          <h5 class="card-title mb-1"><?= htmlspecialchars($p['nom']) ?></h5>
          <p class="card-text small text-muted"><?= htmlspecialchars($p['introduction'] ?? '') ?></p>

          <!-- Lien RELATIF pour marcher avec WAMP et avec l’extension VS Code -->
          <a class="btn btn-success btn-sm"
             href="index.php?r=pathologie&slug=<?= urlencode($p['slug']) ?>">
            Voir la fiche
          </a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php $content = ob_get_clean(); require __DIR__ . '/../layout.php'; ?>
