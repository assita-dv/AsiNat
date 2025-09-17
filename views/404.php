
<?php
$title = "Page introuvable";
ob_start();
?>
<div class="container my-5">
  <h1 class="h3 mb-3">Erreur 404</h1>
  <p>La page demandée est introuvable.</p>
  <a class="btn btn-success" href="index.php">Retour à l’accueil</a>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';   // <— ICI (même dossier)


/*
// views/404.php
$page_title = 'Erreur 404';
ob_start(); ?>

<div class="container py-5 text-center">
  <h1>Erreur 404</h1>
  <p>La page demandée est introuvable.</p>
  <a class="btn btn-primary" href="index.php?r=home">Retour à l'accueil</a>
</div>

<?php
$content = ob_get_clean();
// ICI: chemin correct depuis /views


// en haut de views/404.php
include __DIR__ . '/../layout.php';   // et pas '../layout.php' tout court
*/