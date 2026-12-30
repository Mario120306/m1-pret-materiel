<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/vendor/autoload.php';

use App\Core\Database;

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

$pdo = Database::connexion();
$schema = file_get_contents(__DIR__ . '/schema.sql');
if ($schema === false) {
    fwrite(STDERR, "Impossible de lire schema.sql\n");
    exit(1);
}
$pdo->exec($schema);

$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
echo "Base créée : $nb équipements\n";
