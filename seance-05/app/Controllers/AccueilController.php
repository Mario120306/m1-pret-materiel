<?php
namespace App\Controllers;

use App\Models\Equipement;

class AccueilController
{
    public function index(): void
    {
        afficher('accueil', ['totaux' => Equipement::decompte()], 'Accueil');
    }
}
