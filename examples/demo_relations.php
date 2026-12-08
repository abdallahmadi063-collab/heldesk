<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

$user = new User('Abdallah');

$technician = new User('Lucas');

$ticket = new Ticket(
    1,
    'Ordinateur bloqué',
    'Impossible de démarrer Windows',
    'Haute',
    'Ouvert',
    $user
);

$ticket->assignTo($technician);

$comment1 = new Comment('Premier commentaire');
$comment2 = new Comment('Deuxième commentaire');

$ticket->addComment($comment1);
$ticket->addComment($comment2);
echo "Titre : " 
    . $ticket->getTitle()
    . PHP_EOL;
echo "Créateur : "
    . $ticket->getCreator()->getName()
    . PHP_EOL;

echo "Technicien : "
    . $ticket->getAssignedTechnician()->getName()
    . PHP_EOL;

echo PHP_EOL . "Commentaires :" . PHP_EOL;

foreach ($ticket->getComments() as $comment) {
    echo "- " . $comment->getMessage() . PHP_EOL;
}