<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée');
}

$pretId = filter_input(INPUT_POST, 'pret_id', FILTER_VALIDATE_INT);
if ($pretId === false || $pretId === null || $pretId < 1) {
    http_response_code(400);
    exit('Identifiant de prêt invalide');
}

$pdo = connecter();

try {
    $pdo->beginTransaction();

    $pretRequete = $pdo->prepare("
        SELECT equipement_id
        FROM prets
        WHERE id = :id AND date_retour_effective IS NULL
    ");
    $pretRequete->execute(['id' => $pretId]);
    $pret = $pretRequete->fetch();

    if (!$pret) {
        $pdo->rollBack();
        http_response_code(404);
        exit('Prêt introuvable ou déjà terminé');
    }

    $retourRequete = $pdo->prepare("
        UPDATE prets
        SET date_retour_effective = :date_retour
        WHERE id = :id
    ");
    $retourRequete->execute([
        'date_retour' => date('Y-m-d'),
        'id' => $pretId,
    ]);

    $equipementRequete = $pdo->prepare("
        UPDATE equipements
        SET etat = 'Disponible'
        WHERE id = :id
    ");
    $equipementRequete->execute(['id' => $pret['equipement_id']]);

    $pdo->commit();
    header('Location: detail.php?id=' . (int) $pret['equipement_id']);
    exit;
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    exit('Erreur pendant l’enregistrement du retour');
}
