<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

return [
    ['GET', '#^/$#', [AccueilController::class, 'index']],
    ['GET', '#^/equipements$#', [EquipementController::class, 'liste']],
    ['GET', '#^/equipements/([0-9]+)$#', [EquipementController::class, 'detail']],
    ['GET', '#^/prets/nouveau$#', [PretController::class, 'formulaire']],
    ['POST', '#^/prets/nouveau$#', [PretController::class, 'enregistrer']],
    ['POST', '#^/prets/([0-9]+)/retour$#', [PretController::class, 'retour']],
];
