<?php

require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';
require_once __DIR__ . '/../src/Controllers/TicketController.php';

use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$repository = new InMemoryTicketRepository();

$service = new TicketService($repository);

$controller = new TicketController($service);

echo "=== Création des tickets ===" . PHP_EOL;

$ticket1 = new Ticket(
    1,
    "Écran noir au démarrage",
    "Ouvert"
);

$ticket2 = new Ticket(
    2,
    "Problème de messagerie",
    "Ouvert"
);

$controller->create($ticket1);
$controller->create($ticket2);

echo PHP_EOL . "=== Liste des tickets ===" . PHP_EOL;

foreach ($controller->index() as $ticket) {
    echo $ticket->getId()
        . " - "
        . $ticket->getTitle()
        . " - "
        . $ticket->getStatus()
        . PHP_EOL;
}

echo PHP_EOL . "=== Détail ticket 1 ===" . PHP_EOL;

$ticket = $controller->show(1);

echo $ticket->getTitle()
    . " - "
    . $ticket->getStatus()
    . PHP_EOL;

echo PHP_EOL . "=== Fermeture ticket 1 ===" . PHP_EOL;

$controller->close(1);

echo PHP_EOL . "=== Liste après fermeture ===" . PHP_EOL;

foreach ($controller->index() as $ticket) {
    echo $ticket->getId()
        . " - "
        . $ticket->getTitle()
        . " - "
        . $ticket->getStatus()
        . PHP_EOL;
}

echo PHP_EOL . "=== Tentative de fermeture une deuxième fois ===" . PHP_EOL;

try {
    $controller->close(1);
} catch (Exception $e) {
    echo $e->getMessage() . PHP_EOL;
}