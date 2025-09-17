<?php
ob_start();

/* ====== Image de la pathologie (même logique que list.php) ====== */
$publicFs = __DIR__ . '/../../public/';

$imgWeb = '';                                      // ce qu'on mettra dans <img src="...">
$imgRel = isset($pathologie['image']) ? trim($pathologie['image']) : '';

/* a) chemin provenant de la BDD s’il existe réellement dans /public */
if ($imgRel) {
    $fs = $publicFs . ltrim($imgRel, '/');
    if (is_file($fs)) {
        $imgWeb = ltrim($imgRel, '/');             // chemin web, sans slash initial doublé
    }
}

if (!$imgWeb) {
    $slug = $pathologie['slug'] ?? '';
    foreach ([
        "assets/images/pathologies/{$slug}.svg.png",
        "assets/images/pathologies/{$slug}.svg",
    ] as $try) {
        if (is_file($publicFs . $try)) { $imgWeb = $try; break; }
    }
}

/* c) sinon image par défaut */
if (!$imgWeb) {
    $imgWeb = 'assets/images/pathologies/_default.png';
}

?>



<div class="row g-4 align-items-center mb-4">
  <div class="col-md-7">
    <h1 class="mb-2"><?= htmlspecialchars($pathologie['nom']) ?></h1>
    <?php if (!empty($pathologie['introduction'])): ?>
      <p class="lead text-muted"><?= nl2br(htmlspecialchars($pathologie['introduction'])) ?></p>
    <?php endif; ?>

    <div class="d-flex gap-2 mt-3">
      <a class="btn btn-success"
         href="#tab-recettes" data-bs-toggle="tab" role="tab">Recettes adaptées</a>
      <button class="btn btn-outline-secondary" onclick="window.print()">Imprimer</button>
    </div>
  </div>
 <div class="col-md-5 text-center">
    <img src="<?= htmlspecialchars($imgWeb) ?>"
     alt="<?= htmlspecialchars($pathologie['nom']) ?>"
     class="img-fluid" style="max-height:220px;">

  </div>
</div>

<?php if (!empty($pathologie['rappel_spirituel'])): ?>
  <div class="alert alert-success small">
    <strong>Rappel bien-être :</strong>
    <?= nl2br(htmlspecialchars($pathologie['rappel_spirituel'])) ?>
  </div>
<?php endif; ?>

<ul class="nav nav-tabs mb-3" role="tablist">
  <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-aliments" role="tab">Aliments</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-recettes" role="tab">Recettes</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-remedes" role="tab">Remèdes</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-conseils" role="tab">Hygiène de vie</a></li>
</ul>

<div class="tab-content">

  <!-- Aliments -->
  <!-- Aliments -->
<div class="tab-pane fade show active" id="tab-aliments" role="tabpanel">

  <?php
  // Petit helper de slugification (accents -> ASCII, espaces -> '-')
  if (!function_exists('slugify')) {
    function slugify(string $str): string {
      $s = iconv('UTF-8', 'ASCII//TRANSLIT', $str);   // enlève accents
      $s = strtolower($s);
      $s = preg_replace('~[^a-z0-9]+~', '-', $s);
      return trim($s, '-');
    }
  }

  // Base FS pour tester l'existence des fichiers
  $publicFs = __DIR__ . '/../../public/';

  // Fonction qui retourne un chemin WEB utilisable pour l'image d'un aliment
  if (!function_exists('imgForAliment')) {
    function imgForAliment(array $a, string $publicFs): string {
      // 1) Si la BDD a une image ET qu’elle existe sur le disque
      if (!empty($a['image'])) {
        $rel = ltrim($a['image'], '/');
        if (is_file($publicFs . $rel)) {
          return $rel; // ex: assets/images/aliments/xxx.jpg
        }
      }
      // 2) Sinon on essaie par slug à partir du nom
      $slug = slugify($a['nom'] ?? '');
      foreach (['jpg','png','webp'] as $ext) {
        $candidate = "assets/images/aliments/{$slug}.{$ext}";
        if (is_file($publicFs . $candidate)) {
          return $candidate;
        }
      }
      // 3) Fallback
      return "assets/images/aliments/_default.png";
    }
  }
  ?>


  <!-- ========== À privilégier ========== -->
  <h5 class="mb-3">✅ À privilégier</h5>
  <?php if (!empty($alimentsOk)): ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
      <?php foreach ($alimentsOk as $a): ?>
        <?php $imgWeb = imgForAliment($a, $publicFs); ?>
        <div class="col">
          <div class="card h-100 shadow-sm border-0">
            <img class="card-img-top" src="<?= htmlspecialchars($imgWeb) ?>"
              alt="<?= htmlspecialchars($a['nom']) ?>"
               style="aspect-ratio:4/3;object-fit:cover;">
            <div class="card-body">
              <h6 class="card-title mb-1"><?= htmlspecialchars($a['nom']) ?></h6>
              <?php if (!empty($a['raison'])): ?>
                <p class="card-text small text-muted mb-2"><?= htmlspecialchars($a['raison']) ?></p>
              <?php endif; ?>
              <?php if (!empty($a['impact_score'])): ?>
                <span class="badge text-bg-success">Score <?= (int)$a['impact_score'] ?></span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="text-muted">Pas encore de données.</p>
  <?php endif; ?>

  <hr class="my-4">

  <!-- ========== À éviter ========== -->
  <h5 class="mb-3">⛔ À éviter</h5>
  <?php if (!empty($alimentsNo)): ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
      <?php foreach ($alimentsNo as $a): ?>
        <?php $imgWeb = imgForAliment($a, $publicFs); ?>
        <div class="col">
          <div class="card h-100 shadow-sm border-0">
             <img class="card-img-top" src="<?= htmlspecialchars($imgWeb) ?>"
              alt="<?= htmlspecialchars($a['nom']) ?>"
               style="aspect-ratio:4/3;object-fit:cover;">
            <div class="card-body">
              <h6 class="card-title mb-1"><?= htmlspecialchars($a['nom']) ?></h6>
              <?php if (!empty($a['raison'])): ?>
                <p class="card-text small text-muted mb-2"><?= htmlspecialchars($a['raison']) ?></p>
              <?php endif; ?>
              <?php if (!empty($a['impact_score'])): ?>
                <span class="badge text-bg-danger">Impact <?= (int)$a['impact_score'] ?></span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="text-muted">Pas encore de données.</p>
  <?php endif; ?>

</div>

        </div>
      </div>
    </div>
  </div>
<!-- debut nouveaux --->
  <!-- Recettes -->
  <div class="tab-pane fade" id="tab-recettes" role="tabpanel">
    <div class="row row-cols-1 row-cols-md-2 g-3">
      <?php if (!empty($recettes)): foreach ($recettes as $r): ?>
        <div class="col">
          <div class="card h-100 shadow-sm">
            <?php if (!empty($r['image'])): ?>
              <img class="card-img-top" src="/<?= ltrim($r['image'],'/') ?>" alt="<?= htmlspecialchars($r['titre']) ?>">
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($r['titre']) ?></h5>
              <p class="card-text small text-muted"><?= htmlspecialchars($r['resume'] ?? '') ?></p>
              <a class="btn btn-outline-success btn-sm" href="/AsiNat/public/index.php?r=recette&slug=<?= urlencode($r['slug']) ?>">Voir</a>
            </div>
          </div>
        </div>
      <?php endforeach; else: ?>
        <p class="text-muted">Pas encore de recettes liées.</p>
      <?php endif; ?>
    </div>
  </div>


  <!-- Remèdes -->
<div class="tab-pane fade" id="tab-remedes" role="tabpanel">
  <?php if (empty($remedes)): ?>
    <p class="text-muted">Pas encore de remèdes.</p>
  <?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 g-3">
      <?php foreach ($remedes as $r): ?>
        <div class="col">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-1"><?= htmlspecialchars($r['nom']) ?></h5>

              <?php if (!empty($r['description'])): ?>
                <p class="card-text small mb-2">
                  <?= nl2br(htmlspecialchars($r['description'])) ?>
                </p>
              <?php endif; ?>

              <?php if (!empty($r['posologie'])): ?>
                <p class="card-text">
                  <small><strong>Posologie :</strong>
                    <?= nl2br(htmlspecialchars($r['posologie'])) ?>
                  </small>
                </p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

  
<!-- Conseils d’hygiène -->
<div class="tab-pane fade" id="tab-conseils" role="tabpanel">
  <?php
    // On prévoit 3 champs (si tu choisis de les créer plus tard en BDD),
    // sinon on retombe sur le champ unique 'conseils_hygiene'
    $habitudes = trim($pathologie['habitudes_alimentaires'] ?? '');
    $hygiene   = trim($pathologie['hygiene_generale']       ?? '');
    $sport     = trim($pathologie['activite_physique']      ?? '');

    // Fallback si tu n’as qu’un seul champ 'conseils_hygiene'
    if (!$habitudes && !$hygiene && !$sport) {
      $unique = trim($pathologie['conseils_hygiene'] ?? '');
    }

    // Petit helper d’affichage (multiligne -> <br>)
    $fmt = fn($t) => nl2br(htmlspecialchars($t ?? ''));
    
 ?>

 
  <?php if ($habitudes || $hygiene || $sport || ($unique ?? '')): ?>

    <div class="row g-3">
      <?php if ($habitudes): ?>
        <div class="col-md-6">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <h5 class="card-title mb-2">
                <i class="fa-solid fa-utensils me-2 text-success"></i>
                Habitudes alimentaires
              </h5>
              <div class="text-muted"><?= $fmt($habitudes) ?></div>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($hygiene): ?>
        <div class="col-md-6">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <h5 class="card-title mb-2">
                <i class="fa-solid fa-heart-pulse me-2 text-danger"></i>
                Hygiène de vie générale
              </h5>
              <div class="text-muted"><?= $fmt($hygiene) ?></div>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($sport): ?>
        <div class="col-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-2">
                <i class="fa-solid fa-person-walking me-2 text-primary"></i>
                Activité physique recommandée
              </h5>
              <div class="text-muted"><?= $fmt($sport) ?></div>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!$habitudes && !$hygiene && !$sport && ($unique ?? '')): ?>
        <div class="col-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-2">
                <i class="fa-solid fa-list-check me-2 text-secondary"></i>
                Conseils d’hygiène de vie
              </h5>
              <div class="text-muted"><?= $fmt($unique) ?></div>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>

  <?php else: ?>
    <p class="text-muted">Pas encore de conseils renseignés.</p>
  <?php endif; ?>
</div>

<p class="text-end text-muted small mt-4">
  Dernière mise à jour : <?= htmlspecialchars(date('d/m/Y', strtotime($pathologie['updated_at'] ?? $pathologie['created_at'] ?? 'now'))) ?>
</p>
<?php $content = ob_get_clean(); require __DIR__ . '/../layout.php'; ?>

