<?php
namespace App\Models;

use App\Core\Database;
use Throwable;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $requete = Database::connexion()->prepare("
            SELECT id, emprunteur, email, date_sortie, date_retour_prevue,
                   date_retour_effective, remarques
            FROM prets WHERE equipement_id = :id
            ORDER BY date_sortie DESC, id DESC
        ");
        $requete->execute([':id' => $id]);
        return $requete->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];
        if (($valeurs['emprunteur'] ?? '') === '') {
            $erreurs[] = 'Le nom de l’emprunteur est obligatoire.';
        }
        if (!filter_var($valeurs['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Adresse e-mail invalide.';
        }
        if (($valeurs['date_sortie'] ?? '') === '') {
            $erreurs[] = 'La date de sortie est obligatoire.';
        }
        if (($valeurs['date_retour'] ?? '') === '') {
            $erreurs[] = 'La date de retour prévue est obligatoire.';
        }
        if (($valeurs['date_sortie'] ?? '') !== '' && ($valeurs['date_retour'] ?? '') !== ''
            && $valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'La date de retour ne peut pas être antérieure à la date de sortie.';
        }
        if (($valeurs['date_sortie'] ?? '') !== '' && ($valeurs['date_retour'] ?? '') !== '') {
            $debut = strtotime($valeurs['date_sortie']);
            $fin = strtotime($valeurs['date_retour']);
            if ($debut !== false && $fin !== false
                && (int) ceil(($fin - $debut) / 86400) > 14) {
                $erreurs[] = 'La durée du prêt ne peut pas dépasser 14 jours.';
            }
        }
        $equipementId = filter_var($valeurs['equipement'] ?? null, FILTER_VALIDATE_INT);
        if ($equipementId === false || $equipementId < 1) {
            $erreurs[] = 'Sélectionnez un équipement valide.';
        } elseif (!Equipement::estDisponible((int) $equipementId)) {
            $erreurs[] = 'Cet équipement n’est plus disponible.';
        }
        return $erreurs;
    }

    public static function enregistrer(array $valeurs): bool
    {
        $pdo = Database::connexion();
        $equipementId = (int) $valeurs['equipement'];
        try {
            $pdo->beginTransaction();
            $verrou = $pdo->prepare("SELECT id FROM equipements WHERE id = :id AND etat = 'Disponible'");
            $verrou->execute([':id' => $equipementId]);
            if (!$verrou->fetch()) {
                $pdo->rollBack();
                return false;
            }
            $insert = $pdo->prepare("
                INSERT INTO prets
                    (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                VALUES
                    (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)
            ");
            $insert->execute([
                ':equipement_id' => $equipementId,
                ':emprunteur' => $valeurs['emprunteur'],
                ':email' => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour'],
                ':remarques' => $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
            ]);
            $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id")
                ->execute([':id' => $equipementId]);
            $pdo->commit();
            return true;
        } catch (Throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }

    public static function rendre(int $id): bool
    {
        $pdo = Database::connexion();
        try {
            $pdo->beginTransaction();
            $requete = $pdo->prepare(
                'SELECT equipement_id FROM prets WHERE id = :id AND date_retour_effective IS NULL'
            );
            $requete->execute([':id' => $id]);
            $pret = $requete->fetch();
            if (!$pret) {
                $pdo->rollBack();
                return false;
            }
            $pdo->prepare('UPDATE prets SET date_retour_effective = :date_retour WHERE id = :id')
                ->execute([':date_retour' => date('Y-m-d'), ':id' => $id]);
            $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id")
                ->execute([':id' => $pret['equipement_id']]);
            $pdo->commit();
            return true;
        } catch (Throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }
}
