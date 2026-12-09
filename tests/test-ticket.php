<?php

require_once __DIR__ . '/../src/bootstrap.php';

$user = new Client(1, 'Alice Martin', 'alice@example.com');

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'Le PC reste sur un écran noir au démarrage.',
    'haute',
    'ouvert',
    $user
);

$ticket2 = new Ticket(
    2,
    'Impossible d\'accéder à la messagerie',
    'Le mot de passe est refusé depuis ce matin.',
    'normale',
    'ouvert',
    $user
);

echo "Ticket 1 : " . $ticket1->getTitle() . "\n";
echo "Ticket 2 : " . $ticket2->getTitle() . "\n";

// Indépendance des objets
$ticket1->changeTitle('Titre modifié');

echo "Après modification du ticket 1 :\n";
echo "Ticket 1 : " . $ticket1->getTitle() . "\n";
echo "Ticket 2 : " . $ticket2->getTitle() . "\n";