<?php
$title = "Bienvenue sur AsiNat";
ob_start();
?>
<?php /* views/home.php (version embellie Bootstrap) */ ?>


<!-- HERO -->
<section class="container my-5">
  <div class="hero-soft rounded-4 shadow-sm p-4 p-md-5">
    <div class="row align-items-center gy-4">
      <div class="col-lg-7">
        <h1 class="display-5 fw-bold mb-3">
          Bienvenue sur <span class="brand">AsiNat</span>
        </h1>
        <p class="lead mb-4">
          Trouve des conseils clairs et simples pour mieux vivre avec ta pathologie :
          aliments à privilégier, recettes adaptées, et petits remèdes naturels.
        </p>
        <div class="d-flex gap-2">
        <a href="index.php?r=pathologies" class="btn btn-success btn-lg">Voir les pathologies</a>
          
       <!-- <a href="index.php?r=pathologies" class="btn btn-success btn-lg">Voir les pathologies</a>-->
        <a href="/AsiNat/public/index.php?r=boutique" class="btn btn-outline-success btn-lg">Boutique (vitrine)</a>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="bg-white rounded-4 shadow-sm p-3 p-md-4">
          <img
            src="/public/assets/images/avocat-img.png"
            alt="Santé naturelle"
            class="img-fluid rounded-3"
          >
        </div>
      </div>
    </div>
  </div>
</section>

<!-- COMMENCER ICI -->
<section class="container mb-5">
  <h2 class="h3 fw-bold text-center mb-4">Commencer ici</h2>

<div class="row g-3 g-md-4">
  <!-- Pathologies -->
  <div class="col-md-4">
    <div class="card h-100 shadow-sm border-0">
      <div class="card-body text-center">
        <div class="icon-badge mb-3">
          <img class="icon-img mx-auto"
               src="/public/assets/images/licon-estomac.png"
               alt="Pathologies">
        </div>
        <h5 class="card-title">Pathologies</h5>
        <p class="card-text small text-muted">Liste simple et claire des pathologies disponibles.</p>
        <a href="index.php?r=pathologies" class="btn btn-success btn-sm">Voir la liste</a>
      </div>
    </div>
  </div>

  <!-- Recettes -->
  <div class="col-md-4">
    <div class="card h-100 shadow-sm border-0">
      <div class="card-body text-center">
        <div class="icon-badge mb-3">
          <img class="icon-img mx-auto"
               src="/public/assets/images/asiette-icon.png"
               alt="Recettes adaptées">
        </div>
        <h5 class="card-title">Recettes adaptées</h5>
        <p class="card-text small text-muted">Des idées de repas compatibles (faible sel, faible sucre…).</p>
        <a href="#" class="btn btn-secondary btn-sm disabled" aria-disabled="true">Bientôt</a>
      </div>
    </div>
  </div>

  <!-- Boutique -->
  <div class="col-md-4">
    <div class="card h-100 shadow-sm border-0">
      <div class="card-body text-center">
        <div class="icon-badge mb-3">
          <img class="icon-img mx-auto"
               src="/public/assets/images/icon-boutique.png"
               alt="Boutique">
        </div>
        <h5 class="card-title">Boutique (vitrine)</h5>
        <p class="card-text small text-muted">Produits illustratifs pour valoriser l’interface.</p>
        <a href="index.php?r=boutique" class="btn btn-outline-success btn-sm">Voir la vitrine</a>
      </div>
    </div>
  </div>
</div>

</section>


<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';


