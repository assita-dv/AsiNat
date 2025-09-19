
<?php /* views/layout.php <?php session_start(); ?>*/ ?>
<?php if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); } ?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'AsiNat') ?></title>

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Ton CSS (garde 1 seul include ; ajuste le chemin selon ton projet) -->
  <link rel="stylesheet" href="/public/assets/app.css">
</head>
<body>

<nav class="navbar navbar-expand-lg nav-strong border-0 shadow-sm-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-white" href="index.php?r=home">
      <img src="/public/assets/images/logo-asinat.png" alt="AsiNat" height="28">
      <span>AsiNat</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div id="mainNav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link text-white" href="index.php?r=home">Accueil</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="index.php?r=pathologies">Pathologies</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="index.php?r=boutique">Boutique</a></li>

        <?php if (!empty($_SESSION['user'])): ?>
          <!-- Lien Admin visible seulement connecté -->
          <li class="nav-item"><a class="nav-link text-white" href="index.php?r=admin_pathologies">Admin</a></li>
          <li class="nav-item">
            <a class="btn btn-outline-light btn-sm" href="index.php?r=admin_logout">Déconnexion</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
          <a class="btn btn-light btn-sm" href="index.php?r=admin_login">Connexion</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container pb-5">
  <?= $content ?? '' ?>
</main>

<footer class="footer-strong py-4 border-0 mt-auto">
  <div class="container small d-flex flex-wrap gap-2 justify-content-between align-items-center text-white">
    <div class="d-flex align-items-center gap-2">
      <img src="/public/assets/images/logo-asinat.png" alt="AsiNat" height="18">
      <span>© <?= date('Y') ?> AsiNat</span>
    </div>
    <span class="opacity-75">Version MVP — projet de dossier pro</span>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
