<?php

require_once __DIR__ . '/../src/bootstrap.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

// Méthodes héritées de User
echo "Client      : " . $client->getName() . " / " . $client->getEmail() . "\n";
echo "Technicien  : " . $technician->getName() . " / " . $technician->getEmail() . "\n";

// Méthodes redéfinies
echo "Rôle client      : " . $client->getRole() . "\n";
echo "Rôle technicien  : " . $technician->getRole() . "\n";

// Méthode propre au technicien
echo "Spécialité : " . $technician->getSpeciality() . "\n";

// Méthode héritée qui utilise getRole()
echo $client->getDisplayName() . "\n";
echo $technician->getDisplayName() . "\n";