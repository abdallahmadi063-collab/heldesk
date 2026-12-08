<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

$user = new User('Abdallah');
$technician = new User('Lucas');

$ticket = new Ticket(
    1,
    'PC bloqué',
    'Ne démarre plus',
    'Haute',
    'Ouvert',
    $user
);

$comment1 = new Comment('Premier commentaire');
$comment2 = new Comment('Deuxième commentaire');

assert($ticket->getCreator() === $user);

$ticket->assignTo($technician);

assert(
    $ticket->getAssignedTechnician() === $technician
);

$ticket->addComment($comment1);
$ticket->addComment($comment2);

assert(count($ticket->getComments()) === 2);

assert(
    $ticket->getComments()[0] === $comment1
);

assert(
    $ticket->getComments()[1] === $comment2
);

echo "Tous les tests sont validés !" . PHP_EOL;