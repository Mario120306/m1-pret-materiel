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

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees, EXTR_SKIP);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();
    $pageTitle = $titre;
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['message' => $message], 'Erreur');
}
