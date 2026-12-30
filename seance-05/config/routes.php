<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

use App\Models\Equipement;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);

// Défi A : API JSON.
Flight::route('GET /api/equipements', function (): void {
    Flight::json(Equipement::tous());
});

Flight::route('GET /api/equipements/@id:[0-9]+', function (string $id): void {
    $equipement = Equipement::trouver((int) $id);
    if ($equipement === false) {
        Flight::json(['erreur' => 'Équipement introuvable.'], 404);
        return;
    }
    Flight::json($equipement);
});

Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});

Flight::map('error', function (Throwable $exception): void {
    error_log($exception->getMessage() . "\n" . $exception->getTraceAsString());
    erreur(500, 'Une erreur interne est survenue.');
});
