<?php

require_once __DIR__ . '/../src/bootstrap.php';

// 1 et 2. Un utilisateur et un technicien (deux User pour l'instant)
$user = new User(1, 'Alice Martin', 'alice@example.com');
$technician = new User(2, 'Karim Dupont', 'karim@example.com');

// 3. Un ticket appartenant à l'utilisateur
$ticket = new Ticket(
    12,
    'Connexion impossible',
    'Je n\'arrive plus à me connecter à mon poste.',
    'haute',
    'ouvert',
    $user
);

// 4. Affectation au technicien
$ticket->assignTo($technician);

// 5 et 6. Deux commentaires associés au ticket
$comment1 = new Comment(1, $ticket->getId(), $user, 'Le problème est apparu ce matin.');
$comment2 = new Comment(2, $ticket->getId(), $technician, 'Je prends le ticket en charge.');

$ticket->addComment($comment1);
$ticket->addComment($comment2);

// 7. Affichage
$ticket->display();