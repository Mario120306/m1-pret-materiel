<?php
namespace App\Core;

class Request
{
    public function methode(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function chemin(): string
    {
        $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }

    public function get(string $cle): string
    {
        return trim((string) ($_GET[$cle] ?? ''));
    }

    public function post(string $cle): string
    {
        return trim((string) ($_POST[$cle] ?? ''));
    }
}
