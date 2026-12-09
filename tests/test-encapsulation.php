<?php

require_once __DIR__ . '/../src/bootstrap.php';

$user = new User(1, 'Alice Martin', 'alice@example.com');

$ticket = new Ticket(1, 'Panne réseau', 'Plus de Wi-Fi au 3e étage.', 'normale', 'ouvert', $user);

// Test 1 : lire le titre
echo "Titre : " . $ticket->getTitle() . "\n";

// Test 2 : titre valide
$ticket->changeTitle('Panne réseau étage 3');
echo "Nouveau titre accepté : " . $ticket->getTitle() . "\n";

// Test 3 : titre vide
try {
    $ticket->changeTitle('   ');
    echo "ERREUR : le titre vide a été accepté !\n";
} catch (InvalidArgumentException $e) {
    echo "OK, titre vide refusé : " . $e->getMessage() . "\n";
}

// Test 4 : priorité invalide
try {
    $ticket->changePriority('urgente++');
    echo "ERREUR : la priorité invalide a été acceptée !\n";
} catch (InvalidArgumentException $e) {
    echo "OK, priorité refusée : " . $e->getMessage() . "\n";
}

// Test 5 : priorité valide
$ticket->changePriority('critique');
echo "Priorité acceptée : " . $ticket->getPriority() . "\n";

// Test 6 : accès direct à une propriété privée
try {
    echo $ticket->priority;
    echo "ERREUR : l'accès direct a fonctionné !\n";
} catch (Error $e) {
    echo "OK, accès direct refusé : " . $e->getMessage() . "\n";
}