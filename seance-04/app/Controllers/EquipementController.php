<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = $this->requete->get('q');
        $this->vue('liste', [
            'equipements' => Equipement::tous($recherche),
            'q' => $recherche,
        ], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
            return;
        }
        $this->vue('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement($id),
        ], 'Détail équipement');
    }
}
