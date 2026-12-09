<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

$user = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');
$ticket = new Ticket(12, 'Connexion impossible', 'Description', 'haute', 'ouvert', $user);

check($ticket->getCreator() === $user, 'Le créateur est bien l\'utilisateur attendu');
check($ticket->getAssignedTechnician() === null, 'Un ticket sans affectation retourne null');

$ticket->assignTo($technician);
check($ticket->getAssignedTechnician() === $technician, 'Le technicien affecté est le bon');

$ticket->unassign();
check($ticket->getAssignedTechnician() === null, 'unassign() retire le technicien');

$comment1 = new Comment(1, 12, $user, 'Premier commentaire');
$comment2 = new Comment(2, 12, $technician, 'Second commentaire');

check(count($ticket->getComments()) === 0, 'Un nouveau ticket n\'a aucun commentaire');

$ticket->addComment($comment1);
$ticket->addComment($comment2);

check(count($ticket->getComments()) === 2, 'Le ticket contient 2 commentaires');
check($ticket->getComments()[0] === $comment1, 'Le 1er commentaire correspond');
check($ticket->getComments()[1] === $comment2, 'Le 2e commentaire correspond');