<?php 
echo "Bienvenue dans le projet Helpdesk !";
require_once 'src/Ticket.php';

$ticket1 = new Ticket(
    1,
    'Ordinateur bloqué',
    'Impossible de démarrer Windows',
    'Haute',
    'Ouvert'
);

var_dump($ticket1);