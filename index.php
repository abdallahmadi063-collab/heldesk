<?php 
require_once 'src/Ticket.php';

echo "Bienvenue dans le projet Helpdesk !" . PHP_EOL . PHP_EOL;

require_once 'src/Ticket.php';

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'Impossible de démarrer Windows',
    'Haute',
    'Ouvert'
);

$ticket2 = new Ticket(
    2,
    'Problème de connexion Wi‑Fi',
    'Connexion instable',
    'Normale',
    'Ouvert'
);

$ticket3 = new Ticket(
    3,
    'Accès à la messagerie impossible',
    'Erreur de connexion',
    'Critique',
    'Ouvert'
);

echo "=== ETAT INITIAL ===" . PHP_EOL . PHP_EOL;

$ticket1->display();
echo PHP_EOL;

$ticket2->display();
echo PHP_EOL;

$ticket3->display();
echo PHP_EOL;

$ticket2->changePriority('Haute');

$ticket3->changeTitle('Messagerie complètement inaccessible');

$ticket1->close();

echo PHP_EOL . "=== ETAT FINAL ===" . PHP_EOL . PHP_EOL;

$ticket1->display();
echo PHP_EOL;

$ticket2->display();
echo PHP_EOL;

$ticket3->display();
$ticket1 = new Ticket(
    1,
    'Ordinateur bloqué',
    'Impossible de démarrer Windows',
    'Haute',
    'Ouvert'
);

$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi‑Fi",
    "Connexion instable",
    "Normale",
    "Ouvert"
);

$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "Erreur de connexion",
    "Critique",
    "Ouvert"
);
