#!/bin/bash

set -e

DB="database/banque_sang.db"
SCHEMA="database/schema_sqlite.sql"

if [ -f "$DB" ]; then
    echo "La base de données existe déjà."
    exit 0
fi

sqlite3 "$DB" < "$SCHEMA"

echo "Base de données créée avec succès !"
