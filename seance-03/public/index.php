<?php
require_once dirname(__DIR__) . '/src/config.php';
require_once RACINE . '/src/helpers.php';
require_once RACINE . '/src/db.php';
require_once RACINE . '/src/router.php';
require_once RACINE . '/src/actions.php';

$routes = require RACINE . '/src/routes.php';
$methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$chemin = chemin_courant();

repartir($methode, $chemin, $routes);
