<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$totaux = $pdo->query("
    SELECT etat, COUNT(*) AS nombre
    FROM equipements
    GROUP BY etat
")->fetchAll();

$pageTitle = 'Accueil';
$activePage = 'index';
require __DIR__ . '/inc/header.php';
?>

<main class="container my-5">
  <section class="p-4 rounded-3 bg-light border">
    <h1 class="mb-3">Gestion du prêt de matériel</h1>
    <p class="mb-4">Consultez les équipements disponibles ou enregistrez un nouveau prêt.</p>
    <a class="btn btn-primary" href="liste.php">Voir les équipements</a>
  </section>

  <section class="mt-4">
    <h2 class="h4">Équipements par état</h2>
    <div class="d-flex gap-2 flex-wrap">
      <?php foreach ($totaux as $ligne): ?>
        <span class="badge text-bg-secondary"><?= e($ligne['etat']) ?> : <?= (int) $ligne['nombre'] ?></span>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>
