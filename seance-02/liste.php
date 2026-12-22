<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = trim((string) ($_GET['q'] ?? ''));

if ($q !== '') {
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
    $requete->execute(['q' => '%' . $q . '%']);
    $equipements = $requete->fetchAll();
} else {
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
}

$pageTitle = 'Équipements';
$activePage = 'liste';
require __DIR__ . '/inc/header.php';
?>

<main class="container my-4 my-md-5">
  <h1 class="h2 mb-4">Équipements</h1>

  <form method="get" class="row g-2 mb-4" role="search">
    <div class="col-md-8">
      <label class="visually-hidden" for="q">Rechercher par désignation</label>
      <input class="form-control" type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation">
    </div>
    <div class="col-md-4">
      <button class="btn btn-primary" type="submit">Rechercher</button>
      <a class="btn btn-outline-secondary" href="liste.php">Réinitialiser</a>
    </div>
  </form>

  <?php if ($equipements === []): ?>
    <p class="alert alert-info">Aucun équipement</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th scope="col">Référence</th>
            <th scope="col">Désignation</th>
            <th scope="col">État</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($equipements as $eq): ?>
            <?php
              $classe = match ($eq['etat']) {
                  'Disponible' => 'text-bg-success',
                  'Prêté' => 'text-bg-warning',
                  'En panne' => 'text-bg-danger',
                  default => 'text-bg-secondary',
              };
            ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><span class="badge <?= $classe ?>"><?= e($eq['etat']) ?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>
