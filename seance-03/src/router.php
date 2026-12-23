<?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {
        $trouve = [];
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map('intval', $trouve));
        return;
    }

    if ($chemin_connu) {
        header('Allow: ' . implode(', ', array_unique(array_column(
            array_filter($routes, static function (array $route) use ($chemin): bool {
                return preg_match($route[1], $chemin) === 1;
            }),
            0
        ))));
        erreur(405, 'Méthode non autorisée pour cette adresse.');
        return;
    }

    erreur(404, 'Page introuvable.');
}
