<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté' => 'text-bg-warning',
        'En panne' => 'text-bg-danger',
        default => 'text-bg-secondary',
    };
}

function url(string $chemin): string
{
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function afficher(string $gabarit, array $donnees, string $titre): void
{
    $chemin = Flight::request()->url;
    $chemin = $chemin === '/' ? '/' : rtrim($chemin, '/');

    Flight::render($gabarit, array_merge($donnees, ['chemin' => $chemin]), 'contenu');
    Flight::render('layout', [
        'pageTitle' => $titre,
        'chemin' => $chemin,
    ]);
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    Flight::response()->status($code);
    afficher('erreur', ['message' => $message], 'Erreur');
    Flight::stop($code);
}
