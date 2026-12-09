# Bilan du Jour 2

1. **Pourquoi un ticket ne doit-il pas hériter de User ?**
   Parce qu'un ticket n'est pas un utilisateur : la relation « est un » ne
   fonctionne pas. Un ticket possède un créateur, il ne l'est pas.

2. **Quel est l'intérêt de rendre User abstraite ?**
   On évite de créer un utilisateur sans type précis. La classe regroupe ce
   qui est commun (id, nom, e-mail) et oblige les classes filles à définir
   leur rôle.

3. **Différence entre classe abstraite et interface ?**
   Une classe abstraite peut contenir des propriétés et du code, et une
   classe n'en hérite qu'une seule. Une interface ne contient que des
   signatures de méthodes, et une classe peut en implémenter plusieurs.

4. **Pourquoi une interface pour les notifications ?**
   Des classes sans lien entre elles (Ticket, Comment) peuvent s'engager sur
   le même comportement, sans partager de parent.

5. **Intérêt du polymorphisme pour une application qui évolue ?**
   On peut ajouter de nouvelles classes qui respectent le contrat sans
   modifier le code existant qui les utilise.

6. **Pourquoi un service dépend-il d'une interface plutôt que d'une classe
   concrète ?**
   Pour pouvoir remplacer l'implémentation sans toucher au service, et
   faciliter les tests.

7. **Quand une relation entre objets est-elle préférable à l'héritage ?**
   Quand la relation est de type « possède un » ou « utilise un » et non
   « est un ». L'héritage crée un lien fort, la relation reste souple.