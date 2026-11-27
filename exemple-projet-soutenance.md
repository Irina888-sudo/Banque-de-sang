# Conception d'une application  gestion de note des eleves en lycee et la salaire des enseignants 

## 1. Contexte

### 1.1 Cadre général
Un lycee qui utilise encore des methodes traditionnelle pour gerer les notes des eleves et aussi tous les donnees concernant la salaire des enseignants 

### 1.2 Cadre spécifique
Un lycee qui utilise encore des methodes traditionnelle pour gerer les notes des eleves et aussi tous les donnees concernant la salaire des enseignants 
     
### 1.3 Situation actuelle
Les notes des eleves sont calculer a mains ou calculatrice ou avec un excel, et les donnnes ne sont pas vraiment en securite 

### 1.4 Constat

| Difficulté observée | Conséquence | Source / preuve |
|---|---|---|
| Double saisie (cahier puis Excel) | des heures de travail | risque de fatigue et inefficacite de calcul

---

## 2. Problématique

### 2.1 Énoncé du problème
Le calcul manuel des notes des eleves peuvent entrainer des erreurs et si il y a un erreur dons on doit tout remettre a jour le rang de l'eleve, sa moyenne , et la moyenne de classe 
Aux niveau des enseignants, on doit revoir touis ses conger , absences manuellement pour connaitre son salaire 

### 2.2 Question centrale
> **Comment informatiser le suivi des notes des eleves et la salaire des enseignants, avec un outil simple et peu coûteux ?**


### 2.3 Questions secondaires
1. Quelles sont les erreurs frequent que la gestionnaire de note et de salaire subit ?
2. Quels besoins expriment les enseignants et le RH ?
3. Quelle architecture technique est adaptée à un petit budget et à une connexion Internet irrégulière ?

### 2.4 Objectifs
- **Objectif général** : securiser les donnees , faciliter le travail , automatiser les calcul
- **Objectifs spécifiques** :
  - Supprimer la double saisie
  - Gagner plus de temps
  - Eviter les erreurs de calculs sur les notes et salaires 
  - Securisee et stocker les donnees

### 2.5 Périmètre
- **Inclus** : stockage de note pendant l'annee scolaire , gestion de calcul de ses notes, gestion de calcul de salaire selon conge et heure de travail de chaque enseignant 
- **Exclu** : gestion des notes colleges et primaire, juste lycee en ce moment 

---

## 3. Solution

### 3.1 Vue d'ensemble
Une application web responsive, accessible depuis un téléphone ou un ordinateur, permet de calculer les notes des eleves et la gerer la salaire des enseignants.

### 3.2 Fonctionnalités principales

| Fonctionnalité | Besoin couvert | Priorité |
|---|---|---|
| Calculer la moyenne des eleves par trimestre et par annee scolaire  | Economiser plus de temps et eviter les probleme de calcul | Haute |
| Enregistrer l'eleve et voir tous ses notes pendant chaque annee scolaire depuis 2nd jusqu'a terminal | Eviter les pertes de donnees | Haute |
| Un eleve correspond toujours a un email de ses parents, et que on peut envoyer son bulletin par email | Pour que chaque parent soit au courant  | Haute |
| Enregistrer chaque enseignant | Savoir qui sont actif et non | Haute |
| Calcul de salaire des enseignants selon l'heure , le conge | Pour mieux presenter en mode excel automatiquement | Basse |
| Export Excel | Pour mieux presenter en mode excel automatiquement | Basse |


### 3.3 Choix techniques et méthodologiques

| Élément | Choix retenu | Justification |
|---|---|---|
| Langage / outil | Java 8 + JSP + Servlet  + PostgreSQL| Simple et responsive,Adapté à ton environnement Java, Fiable et robuste |
| Architecture | Application web responsive (PWA) | Utilisable sur mobile, tolère les coupures de connexion |


### 3.4 Plan de réalisation
1. **Analyse** : entretiens et observation des pratiques (semaines 1-2)
2. **Conception** : modélisation UML, maquettes (semaines 3-4)
3. **Développement** : module par module (semaines 5-10)
4. **Tests** : essais avec un seul eleves (semaines 11-12)
5. **Déploiement** : mise en service et formation (semaine 13)

### 3.5 Résultats attendus et limites
- **Résultats attendus** : gain d'environ 2h
- **Limites** : dépendance à un minimum de connexion.