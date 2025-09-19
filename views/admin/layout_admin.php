<?php
// pas de double session_start
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Admin • AsiNat') ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/public/assets/app.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg nav-strong border-0 shadow-sm-sm"><!--navbar navbar-dark bg-dark--> 
  <div class="container">
    <a class="navbar-brand" href="index.php?r=admin_pathologies">Admin • AsiNat</a>
    <ul class="navbar-nav ms-auto flex-row gap-3">
      <li class="nav-item"><a class="nav-link" href="index.php?r=admin_pathologies">Pathologies</a></li>
      <li class="nav-item"><a class="nav-link" href="#">Boutique (à venir)</a></li>
      <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="index.php?r=admin_logout">Déconnexion</a></li>
    </ul>
  </div>
</nav>

<main class="container py-4">
  <?= $content ?? '' ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
