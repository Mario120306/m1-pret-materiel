<?php
$pageTitle = $pageTitle ?? 'Prêt de matériel';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary" aria-label="Navigation principale">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigation">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link <?= $activePage === 'index' ? 'active' : '' ?>" href="index.php"<?= $activePage === 'index' ? ' aria-current="page"' : '' ?>>Accueil</a></li>
            <li class="nav-item"><a class="nav-link <?= $activePage === 'liste' ? 'active' : '' ?>" href="liste.php"<?= $activePage === 'liste' ? ' aria-current="page"' : '' ?>>Équipements</a></li>
            <li class="nav-item"><a class="nav-link <?= $activePage === 'formulaire' ? 'active' : '' ?>" href="formulaire.php"<?= $activePage === 'formulaire' ? ' aria-current="page"' : '' ?>>Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
