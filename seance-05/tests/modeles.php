<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

$temporaire = tempnam(sys_get_temp_dir(), 'pret-mvc-');
if ($temporaire === false) {
    fwrite(STDERR, "Impossible de créer la base temporaire.\n");
    exit(1);
}
if (file_exists($temporaire)) {
    @unlink($temporaire);
}
define('DB_FILE', $temporaire);

require dirname(__DIR__) . '/config/config.php';
require dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$pdo = Database::connexion();
$schema = file_get_contents(dirname(__DIR__) . '/schema.sql');
if ($schema === false) {
    fwrite(STDERR, "Impossible de lire schema.sql.\n");
    exit(1);
}
$pdo->exec($schema);

$echecs = 0;
function verifier(bool $condition, string $message): void
{
    global $echecs;
    if ($condition) {
        echo "OK - $message\n";
    } else {
        echo "ÉCHEC - $message\n";
        $echecs++;
    }
}

verifier(count(Equipement::tous()) === 4, 'tous() retourne les quatre équipements');
verifier(count(Equipement::tous('Caméra')) === 1, 'tous() filtre par désignation');
verifier(Equipement::decompte() == ['Disponible' => 2, 'En panne' => 1, 'Prêté' => 1],
    'decompte() retourne les nombres indexés par état');
verifier(Equipement::trouver(1) !== false, 'trouver() trouve un identifiant existant');
verifier(Equipement::trouver(999) === false, 'trouver() refuse un identifiant inexistant');
verifier(count(Equipement::disponibles()) === 2, 'disponibles() ne retourne que les équipements disponibles');

$valeursValid = [
    'emprunteur' => 'Test',
    'email' => 'test@example.com',
    'equipement' => '1',
    'date_sortie' => '2027-01-10',
    'date_retour' => '2027-01-24',
    'remarques' => '',
];
verifier(Pret::valider($valeursValid) === [],
    'valider() accepte exactement 14 jours');

$valeursValid['date_retour'] = '2027-01-25';
verifier(Pret::valider($valeursValid) === ['La durée du prêt ne peut pas dépasser 14 jours.'],
    'valider() rejette une durée supérieure à 14 jours');

$valeursValid['date_retour'] = '2027-01-20';
$valeursValid['email'] = 'adresse-invalide';
verifier(Pret::valider($valeursValid) === ['Adresse e-mail invalide.'],
    'valider() détecte une adresse e-mail invalide');

$valeursValid['email'] = 'test@example.com';
$valeursValid['equipement'] = '2';
verifier(in_array('Cet équipement n’est plus disponible.', Pret::valider($valeursValid), true),
    'valider() détecte un équipement déjà prêté');

$valeursValid['equipement'] = '1';
$valeursValid['date_sortie'] = '2027-02-10';
$valeursValid['date_retour'] = '2027-02-20';
verifier(Pret::valider($valeursValid) === [], 'valider() accepte un dossier valide');
verifier(Pret::enregistrer($valeursValid), 'enregistrer() insère le prêt');
verifier(!Equipement::estDisponible(1), 'enregistrer() passe l’équipement à Prêté');

$pret = $pdo->query("SELECT id FROM prets WHERE emprunteur = 'Test' ORDER BY id DESC LIMIT 1")
    ->fetchColumn();
verifier(is_numeric($pret) && Pret::rendre((int) $pret), 'rendre() termine un prêt actif');
verifier(Equipement::estDisponible(1), 'rendre() remet l’équipement Disponible');

$pdo = null;
Database::fermer();
if (file_exists($temporaire) && !unlink($temporaire)) {
    fwrite(STDERR, "Impossible de supprimer la base temporaire.\n");
    exit(1);
}
if ($echecs > 0) {
    fwrite(STDERR, "\n$echecs échec(s).\n");
    exit(1);
}
echo "\nToutes les vérifications ont réussi.\n";
