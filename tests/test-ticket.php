<?php
require_once __DIR__ . '/../src/Computer.php';
require_once __DIR__ . '/../src/Ticket.php';
require_once __DIR__ . '/../src/HelpdeskConfig.php';

$ticket = new Ticket(
    1,
    "Problème imprimante",
    "L'imprimante ne répond plus",
    "Moyenne",
    "Ouvert"
);

                        // PHP_EOL c'est comme <br> en html (un espace) mais j'ai mis ca parce que <br> s'affiche litteralement <br> dans le terminal
                        
$ticket->display();
echo PHP_EOL;

$ticket->changeTitle("Imprimante hors service");
$ticket->changePriority("Haute");
$ticket->close();
$ticket->display();

$computer1 = new Computer(
    1,
    'Dell',
    'Latitude 5520',
    true,
    new DateTimeImmutable('2024-01-15')
);

echo $computer1->getPurchaseDate()->format('d/m/Y') . PHP_EOL;

echo "Application : " . HelpdeskConfig::APPLICATION_NAME . PHP_EOL;

echo "Nombre max de tickets : "
    . HelpdeskConfig::MAX_TICKETS
    . PHP_EOL;

echo "Priorité par défaut : "
    . HelpdeskConfig::DEFAULT_PRIORITY
    . PHP_EOL;