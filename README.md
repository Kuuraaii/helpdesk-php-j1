# Helpdesk PHP

## Présentation
Application de gestion des incidents informatiques développée en PHP 8.4 avec
la programmation orientée objet. Les collaborateurs créent des tickets, les
techniciens les prennent en charge et les commentent.

Le projet évolue jour après jour :
- Jour 1 : classe Ticket, encapsulation, règles métier
- Jour 2 : relations entre objets, héritage, interfaces, polymorphisme

## Prérequis
- PHP 8.4
- Git

## Version de PHP utilisée
PHP 8.4.28

## Exécuter les scripts
php index.php
php examples/demo_relations.php
php examples/demo_inheritance.php
php examples/demo_polymorphism.php

## Exécuter les tests
php tests/TicketTest.php
php tests/UserTest.php
php tests/NotificationTest.php
php tests/test-ticket.php
php tests/test-encapsulation.php

## Fonctionnalités du Jour 2
- Un ticket référence son créateur (association avec un objet User)
- Un ticket peut être affecté à un technicien (assignTo, unassign)
- Un ticket contient une collection de commentaires (composition)
- Classe abstraite User, avec les classes filles Client et Technician
- Redéfinition de getRole() dans chaque classe fille
- Interface NotifiableInterface implémentée par Ticket et Comment
- Polymorphisme : displayNotification() accepte tout objet notifiable

## Choix de conception
- User est abstraite : on ne crée jamais un utilisateur sans type
- Technician hérite de User (un technicien est un utilisateur), alors que
  Ticket n'hérite pas de User (un ticket n'est pas un utilisateur)
- assignTo() n'accepte que des Technician : un client ne peut pas être affecté
- Les propriétés restent privées, l'accès se fait par les getters
- Un fichier bootstrap.php charge toutes les classes (pas d'autoload pour le moment)
- Les tests utilisent une fonction check() plutôt que assert(), car les
  assertions peuvent être désactivées selon la configuration PHP
- Les classes User, Client, etc. n'ont pas de namespace pour le moment

## Difficultés rencontrées
- PHP et Git non reconnus sur un deuxième PC : installation avec winget et
  redémarrage du terminal
- Erreur de syntaxe due à une erreur d'écritures de Ticket.php