<?php
function action_accueil(): void
{
    $pdo = connecter();
    $totaux = $pdo->query("
        SELECT etat, COUNT(*) AS nombre
        FROM equipements
        GROUP BY etat
    ")->fetchAll();

    vue('accueil', ['totaux' => $totaux], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();
    $q = trim((string) ($_GET['q'] ?? ''));

    if ($q !== '') {
        $requete = $pdo->prepare("
            SELECT * FROM equipements
            WHERE designation LIKE :q
            ORDER BY reference
        ");
        $requete->execute(['q' => '%' . $q . '%']);
        $equipements = $requete->fetchAll();
    } else {
        $equipements = $pdo->query("
            SELECT * FROM equipements
            ORDER BY reference
        ")->fetchAll();
    }

    vue('liste', ['equipements' => $equipements, 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $requete->execute(['id' => $id]);
    $equipement = $requete->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $historique = $pdo->prepare("
        SELECT id, emprunteur, email, date_sortie, date_retour_prevue,
               date_retour_effective, remarques
        FROM prets
        WHERE equipement_id = :id
        ORDER BY date_sortie DESC, id DESC
    ");
    $historique->execute(['id' => $id]);
    $prets = $historique->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets,
    ], 'Détail équipement');
}

function action_formulaire(): void
{
    $pdo = connecter();
    $equipements = $pdo->query("
        SELECT id, reference, designation
        FROM equipements
        WHERE etat = 'Disponible'
        ORDER BY reference
    ")->fetchAll();

    $valeurs = [
        'emprunteur' => '',
        'email' => '',
        'equipement' => '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => '',
    ];

    $equipementGet = filter_var($_GET['equipement'] ?? null, FILTER_VALIDATE_INT);
    if ($equipementGet !== false && $equipementGet !== null && $equipementGet > 0) {
        $valeurs['equipement'] = (string) $equipementGet;
    }

    vue('formulaire', [
        'equipements' => $equipements,
        'valeurs' => $valeurs,
        'erreurs' => [],
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $equipements = $pdo->query("
        SELECT id, reference, designation
        FROM equipements
        WHERE etat = 'Disponible'
        ORDER BY reference
    ")->fetchAll();

    $valeurs = [
        'emprunteur' => trim((string) ($_POST['emprunteur'] ?? '')),
        'email' => trim((string) ($_POST['email'] ?? '')),
        'equipement' => trim((string) ($_POST['equipement'] ?? '')),
        'date_sortie' => trim((string) ($_POST['date_sortie'] ?? '')),
        'date_retour' => trim((string) ($_POST['date_retour'] ?? '')),
        'remarques' => trim((string) ($_POST['remarques'] ?? '')),
    ];
    $erreurs = [];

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
        $requete = $pdo->prepare('SELECT id, etat FROM equipements WHERE id = :id');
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
                SELECT id FROM equipements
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
                $update = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
                $update->execute(['id' => $equipementId]);
                $pdo->commit();
                rediriger('/equipements/' . (int) $equipementId);
            }
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = 'Une erreur est survenue pendant l’enregistrement.';
        }
    }

    vue('formulaire', [
        'equipements' => $equipements,
        'valeurs' => $valeurs,
        'erreurs' => $erreurs,
    ], 'Nouveau prêt');
}

function action_retour(int $pretId): void
{
    $pdo = connecter();

    try {
        $pdo->beginTransaction();
        $requete = $pdo->prepare("
            SELECT equipement_id
            FROM prets
            WHERE id = :id AND date_retour_effective IS NULL
        ");
        $requete->execute(['id' => $pretId]);
        $pret = $requete->fetch();

        if (!$pret) {
            $pdo->rollBack();
            erreur(404, 'Prêt introuvable ou déjà terminé.');
            return;
        }

        $retour = $pdo->prepare("
            UPDATE prets
            SET date_retour_effective = :date_retour
            WHERE id = :id
        ");
        $retour->execute([
            'date_retour' => date('Y-m-d'),
            'id' => $pretId,
        ]);

        $equipement = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
        $equipement->execute(['id' => $pret['equipement_id']]);
        $pdo->commit();
        rediriger('/equipements/' . (int) $pret['equipement_id']);
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        erreur(500, 'Erreur pendant l’enregistrement du retour.');
    }
}
