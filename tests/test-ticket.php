<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'Le PC reste sur un écran noir au démarrage.',
    'haute',
    'ouvert'
);

$ticket2 = new Ticket(
    2,
    'Impossible d\'accéder à la messagerie',
    'Le mot de passe est refusé depuis ce matin.',
    'normale',
    'ouvert'
);

echo "Ticket 1 : " . $ticket1->title . "\n";
echo "Ticket 2 : " . $ticket2->title . "\n";

$ticket1->title = 'Titre modifié';

echo "Ticket 1 : " . $ticket1->title . "\n";
echo "Ticket 2 : " . $ticket2->title . "\n";