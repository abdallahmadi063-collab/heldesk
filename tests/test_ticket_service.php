<?php

use App\Database\Database;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Services\TicketService;

require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Entities/Ticket.php';
require_once __DIR__ . '/../app/Repositories/TicketRepository.php';
require_once __DIR__ . '/../app/Services/TicketService.php';

// Chargement du fichier .env
$envPath = __DIR__ . '/../.env';
if (is_file($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        putenv(trim($key) . '=' . trim($value, " \t\n\r\0\x0B\"'"));
    }
}

$pdo = Database::getConnection();
$repository = new TicketRepository();
$service = new TicketService($repository, $pdo);

// Récupère un utilisateur existant en base (ex. ID 1)
$validUserId = (int) ($pdo->query('SELECT id FROM users ORDER BY id ASC LIMIT 1')->fetchColumn() ?: 0);
if ($validUserId === 0) {
    exit("Aucun utilisateur en base. Crée d'abord un utilisateur dans la table users." . PHP_EOL);
}

echo "=== TEST 1 : Création valide (user_id = $validUserId) ===" . PHP_EOL;
$validTicket = new Ticket(
    id: 0,
    title: 'Erreur VPN au démarrage',
    status: 'open',
    description: 'Le client VPN affiche une erreur de certificat lors de la connexion.',
    priority: 'high',
    userId: $validUserId
);
$createdId = $service->createTicket($validTicket);
echo "OK -> Ticket créé avec ID : $createdId" . PHP_EOL;

echo PHP_EOL . "=== TEST 2 : Titre vide ===" . PHP_EOL;
try {
    $service->createTicket(new Ticket(0, '   ', 'open', 'Description valide assez longue.', 'normal', $validUserId));
    echo "ERREUR -> Le titre vide n'a pas été bloqué !" . PHP_EOL;
} catch (Throwable $e) {
    echo "OK (bloqué) -> " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "=== TEST 3 : Description trop courte ===" . PHP_EOL;
try {
    $service->createTicket(new Ticket(0, 'Titre valide', 'open', 'Court', 'normal', $validUserId));
    echo "ERREUR -> La description courte n'a pas été bloquée !" . PHP_EOL;
} catch (Throwable $e) {
    echo "OK (bloqué) -> " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "=== TEST 4 : Priorité inconnue ===" . PHP_EOL;
try {
    $service->createTicket(new Ticket(0, 'Titre valide', 'open', 'Description valide assez longue.', 'critique', $validUserId));
    echo "ERREUR -> La priorité invalide n'a pas été bloquée !" . PHP_EOL;
} catch (Throwable $e) {
    echo "OK (bloqué) -> " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "=== TEST 5 : Utilisateur inexistant (user_id = 999) ===" . PHP_EOL;
try {
    $service->createTicket(new Ticket(0, 'Test erreur', 'open', 'Utilisateur inexistant en base.', 'normal', 999));
    echo "ERREUR -> user_id = 999 a été accepté !" . PHP_EOL;
} catch (Throwable $e) {
    echo "OK (bloqué) -> " . $e->getMessage() . PHP_EOL;
}

// Nettoyage du ticket valide créé pour le test (optionnel : commente cette ligne si tu veux le voir dans phpMyAdmin)
$repository->delete($createdId);
echo PHP_EOL . "Nettoyage : ticket de test #$createdId supprimé." . PHP_EOL;