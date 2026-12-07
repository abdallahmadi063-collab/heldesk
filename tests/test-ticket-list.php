<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(
    1,
    'PC bloqué',
    'Ne démarre plus',
    'Haute',
    'Ouvert'
);

$ticket2 = new Ticket(
    2,
    'WiFi instable',
    'Déconnexions fréquentes',
    'Normale',
    'Ouvert'
);

$ticket3 = new Ticket(
    3,
    'Messagerie HS',
    'Impossible d envoyer',
    'Critique',
    'Ouvert'
);

$ticket4 = new Ticket(
    4,
    'Imprimante HS',
    'Erreur impression',
    'Critique',
    'Ouvert'
);
$tickets = [
    $ticket1,
    $ticket2,
    $ticket3,
    $ticket4
];

echo PHP_EOL;
echo "Tickets critiques :" . PHP_EOL;

foreach ($tickets as $ticket) {
    if ($ticket->getPriority() === 'Critique') {
        echo $ticket->getTitle() . PHP_EOL;
    }  
}
//Les tickets sont stockés dans un tableau PHP appelé `$tickets`. 
//Chaque élément du tableau est un objet `Ticket`. Une boucle `foreach` permet de parcourir la collection afin d'afficher les informations des tickets. 
//La fonction `count()` est utilisée pour connaître le nombre total de tickets. 
//Enfin, une condition permet de filtrer et d'afficher uniquement les tickets ayant une priorité critique.