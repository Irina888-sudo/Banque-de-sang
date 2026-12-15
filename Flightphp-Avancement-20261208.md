# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Irina888-sudo |
| ETU 1 (numéro étudiant du membre 1) | 4016 |
| Membre 2 (nom, prénom) | SandroAndrianina |
| ETU 2 (numéro étudiant du membre 2) | 4110 |
| Contexte choisi (gargote, papeterie, autre) | Banque de sang |
| Nom du projet | Ra Iray Aina |
| Adresse du dépôt Git | https://github.com/Irina888-sudo/Banque-de-sang.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [ ] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [ ] Les rôles et la protection des routes fonctionnent
- [ ] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [ ] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | À faire | … |
| 2 | Commandes et lignes de commande | À faire | … |
| 3 | Tri, recherche et filtres | À faire | … |
| 4 | Formulaires complets | À faire | … |
| 5 | Suppression logique et suppression définitive | À faire | … |
| 6 | Tableau de bord | À faire | … |
| 7 | Profil et paramètres | À faire | … |
| 8 | Navigation et retours à l'utilisateur | À faire | … |
| 9 | Design finalisé | À faire | … |
| 10 | Jalon final et démonstration | À faire | … |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 08/12/2026 | 4110 |
| Liste des produits avec leur catégorie | [x] | 08/12/2026 | 4110 |
| Détail d'un produit | [x] | 08/12/2026 | 4110 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 08/12/2026 | 4110 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [ ] | … | … |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

Le groupe sanguin d'un don depend du donneur, donc : *dons.donneur_id* référence *donneurs.id*
Quantite de sang dans un don *(quantite_ml > 0)*

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 08/12/2026 | 4110 |
| Création d'une commande avec plusieurs lignes | [x] | 08/12/2026 | 4110 |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 08/12/2026 | 4110 |
| Total de la commande recalculé à chaque modification des lignes | [ ] | … | … |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x] | 08/12/2026 | 4110 |
| Liste et détail d'une commande avec le client et les lignes | [x] | 08/12/2026 | 4110 |
| Un utilisateur ne modifie que ses propres commandes | [ ] | … | … |
| Annulation d'une commande par le gestionnaire | [ ] | … | … |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total d'une demande est calculé en additionnant les coûts estimatifs de toutes ses lignes (quantite_ml × cout_unitaire).
Le coût unitaire est copié depuis le tarif du groupe sanguin au moment de la demande.
Cela permet de conserver l'historique des tarifs, même si ceux-ci changent ultérieurement. (denormalisation)

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

…

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 09/12/2026 | 4110 |
| Recherche textuelle avec délai de déclenchement | [x] | 09/12/2026 | 4110 |
| Filtres (statut, date, catégorie) | [x] | 09/12/2026 | 4110 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 09/12/2026 | 4110 |
| Message clair quand aucun résultat ne correspond | [x] | 09/12/2026 | 4110 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

le controller prends les criteres depuis un form
le controller grace a un URL dans le routes.php appel la fonction "getAll"
la fonction getAll(...) reçoit tout les arguments et renvoie les resutlats (les arguments ne sont pas obligatoires)

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …
Test réalisé avec 1 000 demandes et 2 000 lignes de demande. Temps de chargement mesuré via Chrome DevTools (Network) : 15 ms.
---

## Étape 4 : Formulaires complets

- [ ] Message d'erreur affiché près du champ concerné
- [ ] Saisie conservée après une erreur
- [ ] Protection contre le double envoi (bouton désactivé ou jeton)
- [ ] Validation côté serveur au moins aussi stricte que côté client
- [ ] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|Inscription	|Email obligatoire, format valide et unique,|Veuillez saisir une adresse email valide. » / « Cette adresse email est déjà utilisée.|
|Inscription  | Mot de passe obligatoire, entre 8 et 72 caractères (octets). | Le mot de passe doit contenir au moins 8 caractères. |
| Inscription | Confirmation identique au mot de passe. | Les mots de passe ne correspondent pas. |
|Connexion	|Email et mot de passe obligatoires, identifiants corrects |	Email ou mot de passe incorrect.
| Donneur	 | Nom obligatoire, 100 caractères maximum.	Le nom est obligatoire | Le nom est trop long (100 lettres maximum).
| Donneur | 	Prénom obligatoire, 100 caractères maximum.	Le prénom est obligatoire. | Le prénom est trop long (100 lettres maximum).
| Donneur | 	Date de naissance obligatoire, format AAAA-MM-JJ, date existante et non future | La date de naissance est obligatoire. / Format attendu : AAAA-MM-JJ. / Cette date n'existe pas. / La date ne peut pas être dans le futur.
| Donneur |	Groupe sanguin obligatoire et existant dans la base de données.	| Choisis un groupe sanguin valide.
|Don	| Donneur obligatoire et existant.|	Veuillez sélectionner un donneur valide.
|Don |	Date du don obligatoire et valide.|	Veuillez saisir une date de don valide.
|Don	| Quantité de sang obligatoire et supérieure à 350 ml.	| La quantité doit être supérieure à 350 ml.
|Don | 	Statut obligatoire parmi : en_attente, valide ou rejete.| 	Veuillez sélectionner un statut valide.
|Demande de sang |	Hôpital obligatoire et existant.|	Veuillez sélectionner un hôpital valide.
| Demande de sang |	Date de demande obligatoire et valide. |	Veuillez saisir une date de demande valide.
| Demande de sang	| Au moins une ligne de demande avec un groupe sanguin valide.|	Veuillez ajouter au moins un groupe sanguin valide.
| Demande de sang	| Quantité demandée obligatoire et supérieure à 100 ml. |	La quantité demandée doit être supérieure à 100 ml.
| Hôpital |	Nom de l'hôpital obligatoire.|	Veuillez saisir le nom de l'hôpital.
| Hôpital |	Localisation obligatoire.|	Veuillez saisir la localisation de l'hôpital.
---

## Étape 5 : Suppression logique et suppression définitive

- [ ] Champ `deleted_at` présent sur les entités concernées
- [ ] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [ ] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

…

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [ ] | … | … |
| Chiffre d'affaires | [ ] | … | … |
| Commandes en attente | [ ] | … | … |
| Choix de la période | [ ] | … | … |
| Graphique d'évolution adapté à la donnée | [ ] | … | … |
| Totaux identiques à ceux des listes | [ ] | … | … |

**Type de graphique choisi et justification :** …

**Requête SQL principale du tableau de bord (à coller) :**

```sql
…
```

---

## Étape 7 : Profil et paramètres

- [ ] Modification du nom et de l'e-mail
- [ ] Changement de mot de passe avec saisie de l'ancien
- [ ] Aucun champ « rôle » accepté dans une requête de profil
- [ ] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** …

---

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [ ] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [ ] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [ ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
