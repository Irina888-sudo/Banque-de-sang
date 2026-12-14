# Étape 5 — Protection des données

**Statut :** À faire ultérieurement

## Objectif

Garantir qu'un utilisateur ne puisse accéder qu'à ses propres données, sans compromettre les permissions des gestionnaires et des administrateurs.

## 1. Modifications de la base de données

Certaines tables ne permettent pas encore d'identifier le propriétaire des données.

| Table | Modification envisagée |
|---|---|
| `donneurs` | Ajouter `utilisateur_id` (nullable, clé étrangère vers `utilisateurs.id`) |
| `demandes` | Ajouter `utilisateur_id` (nullable, clé étrangère vers `utilisateurs.id`) |
| `dons` | Vérifier le propriétaire à travers `donneur_id` |
| `lignes_demande` | Vérifier le propriétaire à travers `demande_id` |

Les champs `utilisateur_id` doivent être nullables pour permettre aux gestionnaires d'enregistrer des données sans propriétaire associé à un compte.

## 2. Contrôle des permissions

- Un utilisateur peut consulter uniquement ses propres dons et demandes.
- Un utilisateur ne peut pas modifier ou supprimer les données d'un autre utilisateur.
- Un gestionnaire peut gérer les donneurs, les dons et les demandes.
- Un administrateur conserve les permissions de gestion.

## 3. Sécurisation des contrôleurs et modèles

- Ajouter des vérifications de propriété dans `DonController`.
- Ajouter des vérifications de propriété dans `DemandeController`.
- Adapter les requêtes SQL pour filtrer les données par `utilisateur_id`.
- Vérifier également la propriété avant toute modification ou suppression.
- Ne jamais faire confiance à un identifiant fourni directement par le navigateur.

## 4. Tests à effectuer

- Un utilisateur A ne peut pas consulter les données de l'utilisateur B.
- Un utilisateur A ne peut pas modifier les données de l'utilisateur B.
- Un utilisateur A ne peut pas supprimer les données de l'utilisateur B.
- Un gestionnaire peut toujours gérer les ressources autorisées.
- Un administrateur conserve ses permissions.

## 5. Commit

Une fois les modifications terminées et vérifiées :

`feat: contrôler les permissions sur les données`

---

**Remarque :** Cette étape doit être réalisée après la mise en place des rôles, des middlewares et de la protection des routes.