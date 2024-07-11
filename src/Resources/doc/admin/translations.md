# Gestion des traductions BO

⬅️ [Index](../README.md)

Les traductions du Back Office sont gérées dans le dossier `translations` du projet. Les fichiers de traductions sont au
format JSON.
<br/>
Chaque mot est associé à une clé qui permet de le retrouver dans le code.

---

## Surcharger les traductions de Sulu et des bundles

Editer le fichier `translations/sulu/custom/admin.{locale}.json` pour ajouter les traductions à surcharger dans la
langue souhaitée.
<br/>
Pour trouver les clés de traductions à surcharger, il est possible de consulter les fichiers de traductions des bundles
dans les vendors.

Exemple pour surcharger les traductions du bundle `SuluFormBundle` :

```json
{
  "sulu_form": {
    "forms": "Formulaires",
    "title": "Titre",
    "search": "Rechercher",
    "form_fields": "Champs du formulaire"
  }
}
```

Il est recommandé de surcharger les traductions par groupe de mots pour faciliter la maintenance (ici dans l'exemple,
les traductions du bundle `SuluFormBundle` sont regroupées sous la clé `sulu_form`) et de trier les groupes par ordre
alphabétique.

---

## Utilisation des variables dans les traductions

Il est possible d'utiliser des variables dans les traductions pour rendre les messages dynamiques. Pour cela, il suffit
de les entourer de `{variable}`. Bien vérifier que la variable est définie dans le code.

Exemple :

```json
{
  "sulu_form": {
    "forms": "Il y a {count} formulaires",
    "title": "Titre",
    "search": "Rechercher",
    "form_fields": "Champs du formulaire"
  }
}
```
