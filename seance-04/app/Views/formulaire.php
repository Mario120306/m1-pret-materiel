<main class="container my-4 my-md-5">
  <h1 class="h2 mb-4">Nouveau prêt</h1>

  <?php if ($erreurs !== []): ?>
    <div class="alert alert-danger" role="alert">
      <strong>Veuillez corriger les erreurs suivantes :</strong>
      <ul class="mb-0">
        <?php foreach ($erreurs as $erreur): ?>
          <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="<?= url('/prets/nouveau') ?>" class="row g-3">
    <div class="col-12">
      <label class="form-label" for="emprunteur">Nom de l’emprunteur</label>
      <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required>
    </div>

    <div class="col-12">
      <label class="form-label" for="email">E-mail</label>
      <input class="form-control" type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
    </div>

    <div class="col-12">
      <label class="form-label" for="equipement">Équipement</label>
      <select class="form-select" id="equipement" name="equipement" required>
        <option value="" disabled<?= $valeurs['equipement'] === '' ? ' selected' : '' ?>>Choisir un équipement</option>
        <?php foreach ($equipements as $equipement): ?>
          <option value="<?= (int) $equipement['id'] ?>"<?= $valeurs['equipement'] === (string) $equipement['id'] ? ' selected' : '' ?>>
            <?= e($equipement['reference']) ?> — <?= e($equipement['designation']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-12 col-md-6">
      <label class="form-label" for="date_sortie">Date de sortie</label>
      <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
    </div>

    <div class="col-12 col-md-6">
      <label class="form-label" for="date_retour">Retour prévu</label>
      <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
    </div>

    <div class="col-12">
      <label class="form-label" for="remarques">Remarques</label>
      <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
    </div>

    <div class="col-12">
      <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
    </div>
  </form>
</main>
