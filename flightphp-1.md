# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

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

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 07/12/2026 |
| 2 | Environnement installé | Terminé | 07/12/2026 |
| 3 | Premier « Hello » avec Flight | Terminé | 07/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 07/12/2026 |
| 5 | Modèle de données et base SQLite | Terminé | 07/12/2026 |
| 6 | Première entité de bout en bout (clients) | À faire | … |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.4)
- [x] Composer installé (version : 2.11)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

1.Url dans le navigateur
2.La route relie "url" avec un controller
3.Ce controller a une fonction et cette fonction renvoi des donnees vers un "view"

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| CRUD donneur | … | x | x | x |
| CRUD don | … | x | x | x |
| CRUD demande | … | x | x | x |
| Validation demande | … | … | x | x |
| CRUD Hopital | … | … | x | x |
| CRUD groupe sanguin | … | x | x | x |
| CRUD compte utilisateur | … | … | … | x |
| Tableau de bord | x | x | x | x |
| Donnee sur le cheminement des dons | x | x | x | x |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Authentification et autorisation : quelle différence ?  | Authentification: Verifie l'identite de celui qui entre VS Autorisation: Controlle ce que l'on peut faire | … |
| Où vérifier les droits ? | RBCA: gestion des acces par roles | … |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ X] | 7-12-26 | ETU4016 |
| Pagination | [ X] | 7-12-26 | ETU4016 |
| Détail | [X ] | 7-12-26  | ETU4016 |
| Page 404 pour un identifiant inexistant | [X ] |7-12-26  | ETU4016 |
| Formulaire de création avec validation côté serveur | [X ] | 7-12-26 | ETU4016 |
| Modification | [X ] | 7-12-26  | ETU4016 |
| Suppression avec confirmation | [ X] | 7-12-26  | ETU4016 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [X ] | 9/12/26 | ETU4016|
| Connexion avec mot de passe haché | [ X] | 9/12/26 | ETU4016 |
| Déconnexion | [X] | 9/12/26 | ETU4016 |
| Protection des pages selon le rôle | [] | 14/12/25 | ETU4110 |
| Contrôle des droits sur chaque route | [ ] | 14/12/25 | ETU4110 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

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
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
