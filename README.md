# Helpdesk PHP - Jour 1

## Présentation
Première brique d'une application de gestion des incidents informatiques.
Le projet représente un ticket sous forme d'objet PHP, avec des règles
métier (priorités et états autorisés, titre non vide).

## Prérequis
- PHP 8.4
- Git

## Version de PHP utilisée
PHP 8.4.28

## Exécuter le projet
php index.php

## Exécuter les tests
php tests/test-ticket.php
php tests/test-methodes.php
php tests/test-encapsulation.php

## Fonctionnalités
- Création de tickets (classe Ticket)
- Propriétés typées et privées (encapsulation)
- Affichage, changement de titre, changement de priorité, fermeture
- Validation : priorités (basse, normale, haute, critique), états
  (ouvert, en_cours, ferme), titre non vide
- Scénario de démonstration avec trois tickets

## Difficultés rencontrées
- PHP non reconnu au départ : installation avec winget