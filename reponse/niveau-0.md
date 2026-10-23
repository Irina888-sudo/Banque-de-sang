# 00-prise-en-main
1/ schéma relationnel des 4 tables


2/`commande_ligne` contient-elle une colonne `prix_unitaire` car si le il y a une modification de prix ca ne risque pas de perturbeer la table
Si les deux valeurs sont differente on p[rend ce qui est dans commandes ligne

3/     
4/le prix on doit le mettre strictement positif
le plat on met un description 
mettre que tous les imformations du plat est obligatoire



5-curl -X POST http://localhost:8080/api/plats \
     -H "Content-Type: application/json" \
     -d '{"nom":"Mofo gasy","prix":300,"id_categorie":1}'
{
    "id": 11,
    "nom": "Mofo gasy",
    "prix": 300,
    "id_categorie": 1
}         
C'est 201 car ca dit que c'est bien creer 

6/X-Powered-By: PHP/8.4.24

7- curl -X POST http://localhost:8080/api/commandes \
     -H "Content-Type: application/json" \
     -d '
{"numero_table": 6,
"lignes": [ { "id_plat": 4, "quantite": 2 }, {"id_plat": 10, "quantite":1} ]}'


## 0.4 Suivre une requête de bout en bout
| 1 | Le formulaire est soumis | `components/PlatForm.vue` | function enregistrer()|
| 2 | La requête HTTP est construite |frontend/src/api.js | `requete()` |
| 3 | Vite transmet `/api/...` au port 8080 | frontend/vite.config.js| defineConfig() |
| 4 | CodeIgniter choisit le contrôleur |/backend/App/Config/Rotues.php |group('api', ['namespace' => 'App\Controllers\Api'] |
| 5 | Le contrôleur lit le JSON |backend/app/Controllers/Api/Plats.php | donneesJson() |
| 6 | Les règles de validation sont vérifiées | backend/app/Controllers/Api/Plats.php |erreurValidation() |
| 7 | La ligne est insérée |backend/app/Controllers/Api/Plats.php | insert()|
| 8 | Le formulaire prévient l’écran parent |/frontend/src/components/PlatList.vue | `emit(…)` |
| 9 | L’écran recharge la liste | `views/CarteView.vue` |charger() |

8/Dans Services/CommandeService.php
Commandes.php : lit le JSON , appelle le service et renvoie la reponse 


## 0.5 Repérer les notions de Vue
| Notion | À quoi ça sert | Votre exemple |
|---|---|---|
| `ref()` | une variable dont le changement met l’écran à jour | grep -rn "ref("frontend/src)" |
| `computed()` | une valeur calculée à partir d’autres, recalculée automatiquement | grep -rn "computed(" frontend/src|
| `v-for` | répéter un élément pour chaque élément d’une liste | grep -rn "v-for" frontend/src |
| `v-if` / `v-else` | afficher un élément seulement si une condition est vraie |grep -rn "v-if|v-else" frontend/src |
| `v-model` | lier un champ de formulaire à une variable, dans les deux sens | <input v-model ="form.nom"> |
| `defineProps` | recevoir des données du composant parent | defineProps({ plats: Array })|
| `defineEmits` / `emit` | envoyer un événement au composant parent |defineEmits({ plats: Array }) |
| `onMounted` | exécuter du code quand le composant apparaît | onMounted(charger)|

## 0.6 Premières modifications
a-
b-argote=# select * from categorie;
 id | libelle 
----+---------
  1 | Plat
  2 | Soupe
  3 | Boisson
  4 | Goûter
(4 lignes)

11/Parce que  le code lit des codes recharger avant de montrer dans l'affichage