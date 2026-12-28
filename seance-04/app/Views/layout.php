<?php
$pageTitle = $pageTitle ?? 'Prêt de matériel';
$chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$chemin = $chemin === '/' ? '/' : rtrim($chemin, '/');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary" aria-label="Navigation principale">
      <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigation">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link <?= $chemin === '/' ? 'active' : '' ?>" href="<?= url('/') ?>"<?= $chemin === '/' ? ' aria-current="page"' : '' ?>>Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= str_starts_with($chemin, '/equipements') ? 'active' : '' ?>" href="<?= url('/equipements') ?>"<?= str_starts_with($chemin, '/equipements') ? ' aria-current="page"' : '' ?>>Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= str_starts_with($chemin, '/prets') ? 'active' : '' ?>" href="<?= url('/prets/nouveau') ?>"<?= str_starts_with($chemin, '/prets') ? ' aria-current="page"' : '' ?>>Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <?= $contenu ?>

  <footer class="border-top py-3 text-center text-secondary">
    <div class="container">
      <p class="mb-0 small">© 2026 ITUniversity</p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
