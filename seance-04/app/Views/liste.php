<main class="container my-4 my-md-5">
  <h1 class="h2 mb-4">Équipements</h1>

  <form method="get" action="<?= url('/equipements') ?>" class="row g-2 mb-4" role="search">
    <div class="col-md-8">
      <label class="visually-hidden" for="q">Rechercher par désignation</label>
      <input class="form-control" type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation">
    </div>
    <div class="col-md-4">
      <button class="btn btn-primary" type="submit">Rechercher</button>
      <a class="btn btn-outline-secondary" href="<?= url('/equipements') ?>">Réinitialiser</a>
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
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</main>
