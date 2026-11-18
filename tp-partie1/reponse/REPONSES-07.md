# Réponses — TP Gargote Mobile, partie 2 : de JavaScript à TypeScript

Nom et prénom : Mihaja
Groupe :

Répondez en quelques phrases, avec vos mots. Quand une question demande ce que
vous avez observé, décrivez ce que vous avez réellement vu à l'écran ou dans la console.

## Fiche 07 — Migration

Nombre d'erreurs signalées au premier `npm run typecheck` : …

| Incident | En TypeScript, détecté à l'écriture ? | Message du compilateur |
|---|---|---|
| 1. Prix additionnés |  formatAriary(Number(ligne.plat.prix)) }} × {{ ligne.quantite  |does not exist on type 'never' |
| 2. Faute de frappe | disponnible | Property 'disponnible' does not exist on type '{ id: number; nom: string; description?: string | undefined; prix: string; categorie_id: number; disponible: boolean; categorie: { id: number; nom: string; } | null; }'. Did you mean 'disponible'?
|
| 3. API renommée |  |  |
| 4. Mauvais argument | |  Argument of type 'string | string[]' is not assignable to parameter of type 'number'.
  Type 'string' is not assignable to type 'number'.
|
| 5. await oublié | | |

- Q7.1 : le nombre d'erreurs : 64
- Q7.2 : 
- Q7.3 : 45 
- Q7.4 :
