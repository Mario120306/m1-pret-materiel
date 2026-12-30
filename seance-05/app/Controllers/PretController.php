<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

class PretController
{
    public function formulaire(): void
    {
        $equipementGet = filter_var(\Flight::request()->query->equipement ?? null, FILTER_VALIDATE_INT);
        $valeurs = [
            'emprunteur' => '',
            'email' => '',
            'equipement' => $equipementGet !== false && $equipementGet > 0 ? (string) $equipementGet : '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
        ];
        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => [],
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $donnees = \Flight::request()->data;
        $valeurs = [
            'emprunteur' => trim((string) ($donnees->emprunteur ?? '')),
            'email' => trim((string) ($donnees->email ?? '')),
            'equipement' => trim((string) ($donnees->equipement ?? '')),
            'date_sortie' => trim((string) ($donnees->date_sortie ?? '')),
            'date_retour' => trim((string) ($donnees->date_retour ?? '')),
            'remarques' => trim((string) ($donnees->remarques ?? '')),
        ];
        $erreurs = Pret::valider($valeurs);
        if ($erreurs === []) {
            if (!Pret::enregistrer($valeurs)) {
                $erreurs[] = 'Une erreur est survenue pendant l’enregistrement.';
            } else {
                \Flight::redirect('/equipements/' . (int) $valeurs['equipement']);
                return;
            }
        }
        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }

    public function retour(string $id): void
    {
        if (!Pret::rendre((int) $id)) {
            erreur(404, 'Prêt introuvable ou déjà terminé.');
            return;
        }
        \Flight::redirect('/equipements');
    }
}
