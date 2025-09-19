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

