## **1. Version minimale — Matrice des permissions**

À placer dans `documentation/01-cadrage/permissions-par-role.md`.

| Action                               | Visiteur | Utilisateur | Gestionnaire | Admin |
| ------------------------------------ | -------- | ----------- | ------------ | ----- |
| Consulter les informations publiques | ✓        | ✓           | ✓            | ✓     |
| Créer un compte / se connecter       | ✓        | ✓           | ✓            | ✓     |
| Gérer son profil                     | —        | ✓           | ✓            | ✓     |
| Proposer un don                      | —        | ✓           | ✓            | ✓     |
| Suivre ses dons                      | —        | ✓           | ✓            | ✓     |
| Consulter son historique             | —        | ✓           | ✓            | ✓     |
| CRUD donneurs                        | —        | —           | ✓            | ✓     |
| Gérer les dons                       | —        | —           | ✓            | ✓     |
| Créer une demande de sang            | —        | ✓           | ✓            | ✓     |
| Gérer toutes les demandes            | —        | —           | ✓            | ✓     |
| Valider / livrer une demande         | —        | —           | ✓            | ✓     |
| CRUD hôpitaux                        | —        | —           | ✓            | ✓     |
| CRUD groupes sanguins                | —        | —           | ✓            | ✓     |
| Gérer les comptes                    | —        | —           | —            | ✓     |
| Gérer les rôles                      | —        | —           | —            | ✓     |

### **Intérêt du compte utilisateur**

Le compte utilisateur permet au donneur de devenir acteur de son parcours :

- Proposer un don sans se déplacer préalablement.
- Suivre le traitement de sa proposition.
- Consulter son historique.
- Gérer ses informations personnelles.

Il améliore l'autonomie du donneur et facilite le suivi des dons.