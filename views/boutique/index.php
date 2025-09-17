<?php
// views/boutique/index.php

$title = 'Boutique (vitrine)';
ob_start(); // on commence à “capter” le contenu dans $content
?>

<header class="py-5 header-boutique" style="background-color: #75836dff;"> 
  <div class="container px-4 px-lg-5 my-5">
   
    <div class="text-center text-white">
      <h1 class="display-4 fw-bolder">AsiNat Boutique</h1>
      <p class="lead fw-normal text-white-50 mb-0">Vitrine – produits inspirés par AsiNat</p>
    </div>
  </div>
</header>
<!--<div class="page-boutique">
  <header class="py-5 hero-boutique">
    <div class="container px-4 px-lg-5 my-5">
      <div class="text-center">
        <h1 class="display-4 fw-bolder">Boutique (vitrine)</h1>
        <p class="lead mb-0">Produits inspirés par AsiNat</p>
      </div>
    </div>

  </header>-->
<section class="py-5">
  <div class="container px-4 px-lg-5 mt-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
      <h2 class="h4 mb-3 mb-md-0">Nos sélections</h2>

      <form method="get" class="d-flex gap-2">
        <input type="hidden" name="r" value="boutique">
        <select class="form-select" name="categorie" onchange="this.form.submit()">
          <option value="">Toutes les catégories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= htmlspecialchars($cat['slug']) ?>"
              <?= isset($_GET['categorie']) && $_GET['categorie'] === $cat['slug'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>

    <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4">
      <?php foreach ($produits as $p): ?>
        <div class="col mb-5">
          <div class="card h-100 shadow-sm">
            <?php if (!empty($p['badge'])): ?>
              <div class="badge bg-dark text-white position-absolute" style="top:0.5rem; right:0.5rem">
                <?= htmlspecialchars($p['badge']) ?>
              </div>
            <?php endif; ?>

            <img class="card-img-top"
                 src="<?= htmlspecialchars($p['image'] ?? 'assets/images/placeholder-450x300.png') ?>"
                 alt="<?= htmlspecialchars($p['titre']) ?>">

            <div class="card-body p-4">
              <div class="text-center">
                <div class="small text-muted mb-1"><?= htmlspecialchars($p['categorie']) ?></div>
                <h5 class="fw-bolder mb-2"><?= htmlspecialchars($p['titre']) ?></h5>
                <p class="mb-2 text-muted" style="min-height:48px;">
                  <?= htmlspecialchars($p['description_courte']) ?>
                </p>

                <?php if (!empty($p['prix_old'])): ?>
                  <span class="text-muted text-decoration-line-through me-1">
                    <?= number_format($p['prix_old'], 2, ',', ' ') ?> €
                  </span>
                <?php endif; ?>
                <span class="fw-bold"><?= number_format($p['prix'], 2, ',', ' ') ?> €</span>
              </div>
            </div>

            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
              <div class="text-center d-grid gap-2">
                <?php if (!empty($p['url_fiche'])): ?>
                  <a class="btn btn-outline-dark" href="<?= htmlspecialchars($p['url_fiche']) ?>">En savoir plus</a>
                <?php endif; ?>
                <a class="btn btn-success"
                   href="mailto:contact@asinat.local?subject=Info%20produit%20<?= urlencode($p['titre']) ?>">
                  Nous contacter
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

      <?php if (empty($produits)): ?>
        <div class="col-12">
          <div class="alert alert-info">Aucun produit dans cette catégorie pour le moment.</div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
$content = ob_get_clean();              // on récupère tout le HTML ci-dessus
include __DIR__ . '/../layout.php';     // et on affiche via ton layout
