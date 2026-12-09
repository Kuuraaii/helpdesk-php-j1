<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

// 1. User est abstraite
try {
    $user = new User(3, 'Test', 'test@example.com');
    check(false, 'User ne devrait pas être instanciable');
} catch (Error $e) {
    check(true, 'Impossible d\'instancier la classe abstraite User');
}

// 2 et 3. Nom et e-mail
check($client->getName() === 'Alice Martin' && $client->getEmail() === 'alice@example.com', 'Le client a un nom et un e-mail');
check($technician->getName() === 'Karim Dupont' && $technician->getEmail() === 'karim@example.com', 'Le technicien a un nom et un e-mail');

// 4 et 5. Rôles
check($client->getRole() === 'Client', 'Le rôle du client est Client');
check($technician->getRole() === 'Technicien', 'Le rôle du technicien est Technicien');

// 6. Spécialité
check($technician->getSpeciality() === 'Réseau', 'La spécialité du technicien est Réseau');

// 7. Compatibilité avec le type User
check($client instanceof User, 'Le client est un User');
check($technician instanceof User, 'Le technicien est un User');