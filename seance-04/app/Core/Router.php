<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $requete): void
    {
        $methode = $requete->methode();
        $chemin = $requete->chemin();
        $cheminConnu = false;

        foreach ($this->routes as [$methodeRoute, $motif, [$classe, $methodeCible]]) {
            $trouve = [];
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }
            $cheminConnu = true;
            if ($methodeRoute !== $methode) {
                continue;
            }
            array_shift($trouve);
            $parametres = array_map('intval', $trouve);
            $controleur = new $classe($requete);
            $controleur->$methodeCible(...$parametres);
            return;
        }

        $controleur = new class($requete) extends Controller {};
        if ($cheminConnu) {
            header('Allow: ' . implode(', ', array_unique(array_column(
                array_filter($this->routes, static fn(array $route): bool => preg_match($route[1], $chemin) === 1),
                0
            ))));
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
            return;
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}
