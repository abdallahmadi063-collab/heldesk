<?php

use App\Database\Database;

// Si tu utilises Composer :
// require_once __DIR__ . '/../vendor/autoload.php';

// Sans Composer (chargement manuel provisoire) :
require_once __DIR__ . '/../app/Database/Database.php';

// Optionnel : charger le .env si tu lances le script en CLI sans variables déjà exportées
$envPath = __DIR__ . '/../.env';
if (is_file($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        putenv("$key=$value");
        $_ENV[$key] = $value;
    }
}

try {
    $pdo1 = Database::getConnection();
    $pdo2 = Database::getConnection();

    echo "Connexion MySQL réussie." . PHP_EOL;
    echo "Même instance PDO réutilisée : " . ($pdo1 === $pdo2 ? "Oui" : "Non") . PHP_EOL;

    $stmt = $pdo1->query("SELECT DATABASE() AS db_name, @@character_set_connection AS charset");
    $info = $stmt->fetch();
    echo "Base active : " . ($info['db_name'] ?? 'aucune') . " | Charset : " . ($info['charset'] ?? 'inconnu') . PHP_EOL;
} catch (\Throwable $e) {
    echo "Échec : " . $e->getMessage() . PHP_EOL;
}