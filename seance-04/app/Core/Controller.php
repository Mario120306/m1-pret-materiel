<?php
namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    protected function vue(string $gabarit, array $donnees, string $titre): void
    {
        extract($donnees, EXTR_SKIP);
        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();
        $pageTitle = $titre;
        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin): void
    {
        header('Location: ' . url($chemin));
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['message' => $message], 'Erreur');
    }
}
