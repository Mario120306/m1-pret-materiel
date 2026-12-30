<main class="container my-4 my-md-5">
  <a class="text-decoration-none d-inline-block mb-3" href="<?= url('/equipements') ?>">Retour à la liste</a>

  <article class="card mb-4">
    <div class="card-body">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
        <h1 class="h3 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
        <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
      </div>

      <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a class="btn btn-primary mt-3" href="<?= url('/prets/nouveau') ?>?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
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
              <form class="d-inline ms-2" method="post" action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>">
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
