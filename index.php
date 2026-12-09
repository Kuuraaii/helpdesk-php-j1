<?php

require_once __DIR__ . '/src/bootstrap.php';

echo "=== HELPDESK : scénario de démonstration ===\n\n";

$alice = new Client(1, 'Alice Martin', 'alice@example.com');

// 1. Création de trois tickets
$ticket1 = new Ticket(1, 'Ordinateur ne démarre plus', 'Le PC reste sur un écran noir.', 'haute', 'ouvert', $alice);
$ticket2 = new Ticket(2, 'Problème de connexion Wi-Fi', 'Le Wi-Fi se coupe toutes les 10 minutes.', 'normale', 'ouvert', $alice);
$ticket3 = new Ticket(3, 'Accès à la messagerie impossible', 'Le mot de passe est refusé.', 'critique', 'ouvert', $alice);

// 2. Affichage initial
echo "=== ÉTAT INITIAL ===\n";
$ticket1->display();
$ticket2->display();
$ticket3->display();

// 3. Modifications (uniquement via les méthodes publiques)
$ticket1->changePriority('critique');
$ticket2->changeTitle('Wi-Fi instable au 2e étage');
$ticket3->close();

// 4. Essai d'une valeur invalide : elle doit être refusée
try {
    $ticket1->changePriority('urgente++');
    echo "ERREUR : priorité invalide acceptée !\n";
} catch (InvalidArgumentException $e) {
    echo "Valeur invalide refusée : " . $e->getMessage() . "\n\n";
}

// 5. Affichage final
echo "=== ÉTAT FINAL ===\n";
$ticket1->display();
$ticket2->display();
$ticket3->display();