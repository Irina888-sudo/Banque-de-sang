# Ra Iray Aina — Sécurisation et gestion des rôles

## Objectif
Mettre en place 4 types d'accès :
- **Visiteur** : accès public, sans compte.
- **Utilisateur** : propose des dons et gère ses propres demandes.
- **Gestionnaire** : gère les opérations de la banque de sang.
- **Admin** : accès complet et gestion des comptes.

## Feuille de route

- [X] **1. Clarifier les rôles et permissions**
  - Valider les droits de chaque rôle.
  - Vérifier les rôles dans la base de données.
  - Commit : `docs: définir les permissions par rôle`

- [x] **2. Sécuriser les sessions**
  - Vérifier la connexion et la déconnexion.
  - Stocker correctement l'identité et le rôle.
  - Commit : `feat: sécuriser la gestion des sessions`

- [x] **3. Créer les middlewares**
  - `AuthMiddleware` : vérifier la connexion.
  - `RoleMiddleware` : vérifier les rôles autorisés.
  - Commit : `feat: ajouter les middlewares d'autorisation`

- [x] **4. Protéger les routes**
  - Séparer routes publiques et privées.
  - Appliquer les middlewares selon les rôles.
  - Commit : `feat: protéger les routes selon les rôles`

- [Plus tard] **5. Protéger les données**
  - Vérifier les droits sur chaque ressource.
  - Empêcher l'accès aux données d'un autre utilisateur.
  - Commit : `feat: contrôler les permissions sur les données`

- [ ] **6. Gérer les redirections et refus d'accès**
  - Rediriger les visiteurs non connectés.
  - Afficher une page 403 si l'accès est interdit.
  - Commit : `feat: gérer les accès refusés`

## Règle de progression

Une étape = une fonctionnalité terminée + vérification nécessaire + commit.

**Objectif final :** aucune route ni donnée sensible accessible sans autorisation.