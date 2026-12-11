<?php

use App\Database\Database;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;

// Si tu as Composer / autoload :
// require_once __DIR__ . '/../vendor/autoload.php';

// Chargement manuel si besoin :
require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Entities/Ticket.php';
require_once __DIR__ . '/../app/Repositories/TicketRepository.php';

// Chargement optionnel de .env en CLI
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

$pdo = Database::getConnection();
$repo = new TicketRepository();

// 1. Créer un utilisateur de test (ou réutiliser s'il existe déjà)
$testEmail = 'test.helpdesk@example.local';
$stmtUser = $pdo->prepare('SELECT id FROM users WHERE email = :email');
$stmtUser->execute(['email' => $testEmail]);
$userId = (int) ($stmtUser->fetchColumn() ?: 0);

if ($userId === 0) {
    $insertUser = $pdo->prepare('
        INSERT INTO users (firstname, lastname, email, password, role)
        VALUES (:firstname, :lastname, :email, :password, :role)
    ');
    $insertUser->execute([
        'firstname' => 'Test',
        'lastname' => 'User',
        'email' => $testEmail,
        'password' => password_hash('Secret123!', PASSWORD_DEFAULT),
        'role' => 'user',
    ]);
    $userId = (int) $pdo->lastInsertId();
}
echo "1. Utilisateur de test ID : $userId" . PHP_EOL;

// 2. Créer un ticket pour cet utilisateur
$ticket = new Ticket(
    id: 0,
    title: 'PC ne démarre plus',
    status: 'open',
    description: 'Aucun affichage sur l’écran au démarrage du poste.',
    priority: 'normal',
    userId: $userId
);
$createdId = $repo->create($ticket);
echo "2. Ticket créé avec ID : $createdId" . PHP_EOL;

// 3. Vérifier que le ticket existe dans MySQL
$allTickets = $repo->findAll();
$existsInAll = array_filter($allTickets, fn(array $row): bool => (int) $row['id'] === $createdId);
echo "3. Présent dans findAll() : " . (!empty($existsInAll) ? 'Oui' : 'Non') . PHP_EOL;

// 4. Récupérer le ticket par son identifiant
$found = $repo->findById($createdId);
echo "4. findById($createdId) : " . ($found ? $found['title'] . ' [' . $found['priority'] . ']' : 'Null') . PHP_EOL;

// 5. Modifier son titre et sa priorité
$updatedTicket = new Ticket(
    id: $createdId,
    title: 'Écran noir après mise à jour',
    status: 'in_progress',
    description: 'L’écran reste noir après la mise à jour système.',
    priority: 'high',
    userId: $userId
);
$isUpdated = $repo->update($updatedTicket);
echo "5. Mise à jour exécutée : " . ($isUpdated ? 'Succès' : 'Échec') . PHP_EOL;

// 6. Vérifier que les modifications sont enregistrées
$afterUpdate = $repo->findById($createdId);
echo "6. Après update -> Titre : " . ($afterUpdate['title'] ?? 'N/A')
    . " | Priorité : " . ($afterUpdate['priority'] ?? 'N/A')
    . " | Statut : " . ($afterUpdate['status'] ?? 'N/A') . PHP_EOL;

// 7. Supprimer le ticket
$isDeleted = $repo->delete($createdId);
echo "7. Suppression ($createdId) : " . ($isDeleted ? 'Supprimé' : 'Non supprimé') . PHP_EOL;

// 8. Vérifier que le ticket n'est plus présent
$afterDelete = $repo->findById($createdId);
echo "8. Présent après suppression : " . ($afterDelete === null ? 'Non (null)' : 'Oui') . PHP_EOL;

// 9. Tester la recherche d'un identifiant inexistant
$missing = $repo->findById(999999);
echo "9. Recherche ID inexistant (999999) : " . ($missing === null ? 'null (OK)' : 'Trouvé') . PHP_EOL;