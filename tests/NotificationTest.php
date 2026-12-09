<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$ticket = new Ticket(12, 'Connexion impossible', 'Description', 'haute', 'ouvert', $client);
$comment = new Comment(1, 12, $client, 'Un commentaire');

// 1 et 2. Implémentation de l'interface
check($ticket instanceof NotifiableInterface, 'Ticket implémente NotifiableInterface');
check($comment instanceof NotifiableInterface, 'Comment implémente NotifiableInterface');

// 3. Messages retournés
check($ticket->getNotificationMessage() !== '', 'Ticket retourne un message');
check($comment->getNotificationMessage() !== '', 'Comment retourne un message');

// Contenu des messages
check(
    str_contains($ticket->getNotificationMessage(), '#12')
        && str_contains($ticket->getNotificationMessage(), 'Connexion impossible')
        && str_contains($ticket->getNotificationMessage(), 'ouvert'),
    'Le message du ticket contient id, titre et état'
);
check(
    str_contains($comment->getNotificationMessage(), '#12'),
    'Le message du commentaire mentionne le ticket #12'
);

// 4, 5, 6. Fonction polymorphe et collection
function notificationToString(NotifiableInterface $item): string
{
    return $item->getNotificationMessage();
}

check(notificationToString($ticket) === $ticket->getNotificationMessage(), 'La fonction fonctionne avec un ticket');
check(notificationToString($comment) === $comment->getNotificationMessage(), 'La fonction fonctionne avec un commentaire');

$items = [$ticket, $comment];
$count = 0;
foreach ($items as $item) {
    if (notificationToString($item) !== '') {
        $count++;
    }
}
check($count === 2, 'La collection de 2 objets notifiables est parcourue en entier');   