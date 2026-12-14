# Ra Iray Aina

Application web de gestion d'une banque de sang.

## Prérequis
- PHP 8.1 ou supérieur
- Composer
- SQLite

## Installation

```bash
git clone <URL_DU_DEPOT>
cd Banque-de-sang
composer install
```

## Base de données

Créer la base SQLite avec le script :

```bash
bash database/create-database.sh
```

## Lancement

```bash
composer start
```

Ouvrir : http://localhost:8000