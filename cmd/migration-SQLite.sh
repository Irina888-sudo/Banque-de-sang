#creer la base SQLite
cd database/
touch database/banque_sang.db

#Exécute les scripts
sqlite3 database/banque_sang.db < database/schema_sqlite.sql

sqlite3 database/banque_sang.db < database/seed_sqlite.sql

#entrer dans la base
sqlite3 database/banque_sang.db

.tables
SELECT * FROM donneurs;
