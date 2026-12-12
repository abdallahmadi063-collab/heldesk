<?php

declare(strict_types=1);

use App\Database\Database;
use App\Repositories\TicketRepository;
use App\Services\TicketService;

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Protection de la page privée : redirection si non connecté
if (!isset($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}

require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Entities/Ticket.php';
require_once __DIR__ . '/../app/Repositories/TicketRepository.php';
require_once __DIR__ . '/../app/Services/TicketService.php';

// Chargement des variables d'environnement depuis .env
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
$ticketService = new TicketService(new TicketRepository(), $pdo);
$tickets = $ticketService->getAllTickets();
$currentUser = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet"
    >  
    <title>Accueil — Helpdesk</title>    
</head>
<body>
    <h1>Helpdesk — Tickets</h1>

    <p>
        Connecté en tant que :
        <strong><?= htmlspecialchars((string) ($currentUser['firstname'] ?? '') . ' ' . (string) ($currentUser['lastname'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
        (<?= htmlspecialchars((string) ($currentUser['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?> —
        <?= htmlspecialchars((string) ($currentUser['role'] ?? 'user'), ENT_QUOTES, 'UTF-8') ?>)
        | <a href="/logout.php">Se déconnecter</a>
    </p>

    <?php if (empty($tickets)): ?>
        <p>Aucun ticket enregistré pour le moment.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Statut</th>
                    <th>Priorité</th>
                    <th>Auteur (user_id)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $ticket['id'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $ticket['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="badge text-bg-success">
                                <?= htmlspecialchars((string) $ticket['status'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>        
                        <td>
                            <span class="badge text-bg-success">
                                <?= htmlspecialchars((string) $ticket['status'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>    
                        <td><?= htmlspecialchars((string) $ticket['user_id'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>