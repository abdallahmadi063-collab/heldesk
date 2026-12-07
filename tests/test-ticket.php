<?php 
require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'Le PC reste bloqué au démarrage',
    'Haute',
    'Ouvert'
);

$ticket2 = new Ticket(
    2,
    'Impossible d\'accéder à la messagerie',
    'Erreur de connexion Outlook',
    'Moyenne',
    'En cours'
);

echo $ticket1->title ."   
";
echo $ticket2->title;
