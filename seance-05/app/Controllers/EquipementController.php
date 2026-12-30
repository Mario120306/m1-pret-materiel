<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (\Flight::request()->query->q ?? ''));
        afficher('liste', [
            'equipements' => Equipement::tous($recherche),
            'q' => $recherche,
        ], 'Équipements');
    }

    public function detail(string $id): void
    {
        $equipementId = (int) $id;
        $equipement = Equipement::trouver($equipementId);
        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
            return;
        }
        afficher('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement($equipementId),
        ], 'Détail équipement');
    }
}
