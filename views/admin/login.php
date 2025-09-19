<?php
$title = "Connexion administrateur";
ob_start();
?>
<div class="container my-5" style="max-width:520px;">
  <h1 class="h3 mb-4 text-center">Connexion administrateur</h1>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" action="index.php?r=admin_login">
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Mot de passe</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <button class="btn btn-success w-100" type="submit">Se connecter</button>
  </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php'; // remonte d’un dossier vers /views/layout.php
