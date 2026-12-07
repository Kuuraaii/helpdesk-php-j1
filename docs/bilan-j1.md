# Bilan du Jour 1

1. **Classe et objet** : la classe est le moule qui décrit les propriétés et
   méthodes ; l'objet est une instance concrète créée à partir de ce moule.

2. **Plusieurs objets d'une même classe** : la classe décrit la structure, pas
   les valeurs. Chaque `new` crée un objet avec ses propres valeurs.

3. **Constructeur** : méthode appelée automatiquement à la création de l'objet,
   qui initialise ses propriétés.

4. **Propriétés** : elles stockent les informations de l'objet (son état).

5. **Propriété et méthode** : une propriété est une donnée, une méthode est une
   action (une fonction de la classe).

6. **Propriétés privées** : elles empêchent de modifier l'objet n'importe
   comment depuis l'extérieur et protègent la cohérence des données.

7. **Méthode publique** : c'est l'interface de l'objet, le seul chemin autorisé
   pour lire ou modifier ses données.

8. **Contrôler les valeurs reçues** : pour éviter d'enregistrer des données
   incohérentes (priorité inconnue, titre vide).

9. **Méthode d'instance et statique** : une méthode d'instance travaille sur un
   objet précis (`$this`) ; une méthode statique appartient à la classe et
   s'appelle sans créer d'objet (`Classe::methode()`).

10. **Séparer Ticket et scénario** : la classe devient réutilisable et testable,
    et chaque fichier a une seule responsabilité.