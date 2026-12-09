<?php

require_once __DIR__ . '/../src/bootstrap.php';

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . "\n";
}

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

$ticket = new Ticket(12, 'Connexion impossible', 'Description', 'haute', 'ouvert', $client);
$comment = new Comment(1, $ticket->getId(), $technician, 'Je prends le ticket en charge.');

// Appels directs
displayNotification($ticket);
displayNotification($comment);

echo "---\n";

// Collection d'objets notifiables
$items = [$ticket, $comment];

foreach ($items as $item) {
    displayNotification($item);
}