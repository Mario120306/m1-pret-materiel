<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $equipementGet = filter_var($this->requete->get('equipement'), FILTER_VALIDATE_INT);
        $valeurs = [
            'emprunteur' => '',
            'email' => '',
            'equipement' => $equipementGet !== false && $equipementGet > 0 ? (string) $equipementGet : '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
        ];
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => [],
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'equipement' => $this->requete->post('equipement'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques' => $this->requete->post('remarques'),
        ];
        $erreurs = Pret::valider($valeurs);
        if ($erreurs === []) {
            if (!Pret::enregistrer($valeurs)) {
                $erreurs[] = 'Une erreur est survenue pendant l’enregistrement.';
            } else {
                $this->rediriger('/equipements/' . (int) $valeurs['equipement']);
            }
        }
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }

    public function retour(int $id): void
    {
        if (!Pret::rendre($id)) {
            $this->erreur(404, 'Prêt introuvable ou déjà terminé.');
            return;
        }
        $this->rediriger('/equipements');
    }
}
