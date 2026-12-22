<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    http_response_code(404);
    $pageTitle = 'Équipement introuvable';
    $activePage = 'liste';
    require __DIR__ . '/inc/header.php';
    echo '<main class="container my-5"><p class="alert alert-danger">Équipement introuvable.</p></main>';
    require __DIR__ . '/inc/footer.php';
    exit;
}

$requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
$requete->execute(['id' => $id]);
$equipement = $requete->fetch();

if (!$equipement) {
    http_response_code(404);
    $pageTitle = 'Équipement introuvable';
    $activePage = 'liste';
    require __DIR__ . '/inc/header.php';
    echo '<main class="container my-5"><p class="alert alert-danger">Équipement introuvable.</p></main>';
    require __DIR__ . '/inc/footer.php';
    exit;
}

$historique = $pdo->prepare('
    SELECT id, emprunteur, email, date_sortie, date_retour_prevue,
           date_retour_effective, remarques
    FROM prets
    WHERE equipement_id = :id
    ORDER BY date_sortie DESC, id DESC
');
$historique->execute(['id' => $id]);
$prets = $historique->fetchAll();

$classe = match ($equipement['etat']) {
    'Disponible' => 'text-bg-success',
    'Prêté' => 'text-bg-warning',
    'En panne' => 'text-bg-danger',
    default => 'text-bg-secondary',
};

$pageTitle = 'Détail équipement';
$activePage = 'liste';
require __DIR__ . '/inc/header.php';
?>

<main class="container my-4 my-md-5">
  <a class="text-decoration-none d-inline-block mb-3" href="liste.php">Retour à la liste</a>

  <article class="card mb-4">
    <div class="card-body">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
        <h1 class="h3 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
        <span class="badge <?= $classe ?>"><?= e($equipement['etat']) ?></span>
      </div>

      <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a class="btn btn-primary mt-3" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
      <?php endif; ?>
    </div>
  </article>

  <section aria-labelledby="historique">
    <h2 class="h4" id="historique">Historique des prêts</h2>
    <?php if ($prets === []): ?>
      <p class="text-secondary">Aucun prêt enregistré.</p>
    <?php else: ?>
      <ul class="list-group">
        <?php foreach ($prets as $pret): ?>
          <li class="list-group-item">
            <strong><?= e($pret['emprunteur']) ?></strong>
            · <?= e($pret['date_sortie']) ?> au <?= e($pret['date_retour_prevue']) ?>
            <?php if ($pret['date_retour_effective'] !== null): ?>
              — retour effectué le <?= e($pret['date_retour_effective']) ?>
            <?php else: ?>
              — prêt en cours
              <form class="d-inline ms-2" method="post" action="retour.php">
                <input type="hidden" name="pret_id" value="<?= (int) $pret['id'] ?>">
                <button class="btn btn-sm btn-outline-success" type="submit">Enregistrer le retour</button>
              </form>
            <?php endif; ?>
            <?php if ($pret['remarques'] !== null && $pret['remarques'] !== ''): ?>
              <div class="small text-secondary"><?= e($pret['remarques']) ?></div>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>
