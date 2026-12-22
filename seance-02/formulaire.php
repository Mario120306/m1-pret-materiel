<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];
$valeurs = [
    'emprunteur' => '',
    'email' => '',
    'equipement' => '',
    'date_sortie' => '',
    'date_retour' => '',
    'remarques' => '',
];

$equipements = $pdo->query("
    SELECT id, reference, designation
    FROM equipements
    WHERE etat = 'Disponible'
    ORDER BY reference
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $equipementGet = filter_input(INPUT_GET, 'equipement', FILTER_VALIDATE_INT);
    if ($equipementGet !== false && $equipementGet !== null) {
        $valeurs['equipement'] = (string) $equipementGet;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($valeurs as $cle => $_) {
        $valeurs[$cle] = trim((string) ($_POST[$cle] ?? ''));
    }

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = 'Le nom de l’emprunteur est obligatoire.';
    }

    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Adresse e-mail invalide.';
    }

    if ($valeurs['date_sortie'] === '') {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }

    if ($valeurs['date_retour'] === '') {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }

    if ($valeurs['date_sortie'] !== '' && $valeurs['date_retour'] !== ''
        && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'La date de retour ne peut pas être antérieure à la date de sortie.';
    }

    $equipementId = filter_var($valeurs['equipement'], FILTER_VALIDATE_INT);
    if ($equipementId === false || $equipementId < 1) {
        $erreurs[] = 'Sélectionnez un équipement valide.';
    }

    if ($erreurs === []) {
        $requete = $pdo->prepare("
            SELECT id, etat
            FROM equipements
            WHERE id = :id
        ");
        $requete->execute(['id' => $equipementId]);
        $equipement = $requete->fetch();

        if (!$equipement || $equipement['etat'] !== 'Disponible') {
            $erreurs[] = 'Cet équipement n’est plus disponible.';
        }
    }

    if ($erreurs === []) {
        try {
            $pdo->beginTransaction();

            $verrou = $pdo->prepare("
                SELECT id
                FROM equipements
                WHERE id = :id AND etat = 'Disponible'
            ");
            $verrou->execute(['id' => $equipementId]);
            if (!$verrou->fetch()) {
                $pdo->rollBack();
                $erreurs[] = 'Cet équipement n’est plus disponible.';
            } else {
                $insert = $pdo->prepare("
                    INSERT INTO prets
                        (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                    VALUES
                        (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)
                ");
                $insert->execute([
                    'equipement_id' => $equipementId,
                    'emprunteur' => $valeurs['emprunteur'],
                    'email' => $valeurs['email'],
                    'date_sortie' => $valeurs['date_sortie'],
                    'date_retour_prevue' => $valeurs['date_retour'],
                    'remarques' => $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
                ]);

                $update = $pdo->prepare("
                    UPDATE equipements
                    SET etat = 'Prêté'
                    WHERE id = :id
                ");
                $update->execute(['id' => $equipementId]);

                $pdo->commit();
                header('Location: detail.php?id=' . (int) $equipementId);
                exit;
            }
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = 'Une erreur est survenue pendant l’enregistrement.';
        }
    }
}

$pageTitle = 'Nouveau prêt';
$activePage = 'formulaire';
require __DIR__ . '/inc/header.php';
?>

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

  <form method="post" action="formulaire.php" class="row g-3">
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

<?php require __DIR__ . '/inc/footer.php'; ?>
