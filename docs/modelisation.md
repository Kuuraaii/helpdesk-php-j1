# Modélisation métier du Helpdesk

## Objets identifiés

| Objet | Propriétés | Comportements |
|---|---|---|
| Ticket | identifiant, titre, description, priorité, état, date de création | afficher ses informations, modifier le titre, changer la priorité, fermer le ticket |
| Utilisateur | identifiant, nom, prénom, e-mail | afficher ses informations, modifier l'e-mail |

## Pourquoi deux objets séparés ?

Un ticket décrit un problème (titre, priorité, état). Un utilisateur décrit une
personne (nom, e-mail). Ce ne sont pas les mêmes informations, donc on les
sépare. Plus tard, un ticket sera lié à l'utilisateur qui l'a créé.