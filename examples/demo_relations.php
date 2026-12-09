<?php

require_once __DIR__ . '/../src/bootstrap.php';

$user = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

$ticket = new Ticket(
    12,
    'Connexion impossible',
    'Je n\'arrive plus à me connecter à mon poste.',
    'haute',
    'ouvert',
    $user
);

$ticket->assignTo($technician);

$comment1 = new Comment(1, $ticket->getId(), $user, 'Le problème est apparu ce matin.');
$comment2 = new Comment(2, $ticket->getId(), $technician, 'Je prends le ticket en charge.');

$ticket->addComment($comment1);
$ticket->addComment($comment2);

$ticket->display();