<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $requete = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $requete->execute([':id' => $id]);
        return $requete->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        if ($recherche !== '') {
            $requete = Database::connexion()->prepare(
                'SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference'
            );
            $requete->execute([':recherche' => '%' . $recherche . '%']);
            return $requete->fetchAll();
        }
        return Database::connexion()->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    }

    public static function disponibles(): array
    {
        $requete = Database::connexion()->prepare(
            "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
        );
        $requete->execute();
        return $requete->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $requete = Database::connexion()->prepare(
            "SELECT 1 FROM equipements WHERE id = :id AND etat = 'Disponible'"
        );
        $requete->execute([':id' => $id]);
        return $requete->fetchColumn() !== false;
    }

    public static function decompte(): array
    {
        $lignes = Database::connexion()->query(
            'SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat'
        )->fetchAll();
        $resultat = [];
        foreach ($lignes as $ligne) {
            $resultat[$ligne['etat']] = (int) $ligne['nombre'];
        }
        return $resultat;
    }
}
