<?php

require_once __DIR__ . '/../src/Ticket.php';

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
