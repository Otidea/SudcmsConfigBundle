# Styles

⬅️ [Gestion des assets](../front_assets.md)

## Convention de nommage

* Les fichiers de style de base sont nommés `mon_fichier.scss`
* Les fichiers de style destinés à être importés dans un autre fichier sont nommés `_mon_fichier.scss`
* Les fichiers de style spécifiques à un template sont nommés `nom_du_template.scss`

## Structure des fichiers de style

* `app.scss` : fichier principal qui importe tous les fichiers de style communs à tous les templates :
    * `_variables.scss` : variables globales
    * `_base.scss` : styles de base
    * `_buttons.scss` : styles des boutons
    * `_forms.scss` : styles des formulaires
    * `_typography.scss` : styles de typographie
    * `_utilities.scss` : classes utilitaires
    * `_responsive.scss` : styles responsives
    * `_animations.scss` : animations
    * `_mon_fichier.scss` : fichier de style commun à tous les templates
* `homepage.scss` : fichier de style spécifique à la page d'accueil
* `nom_du_template.scss` : fichier de style spécifique à un template

```
📦 assets/website/styles/
 ┣ 📜 app.scss
 ┣ 📂 common
 ┃ ┣ 📜 _variables.scss
 ┃ ┣ 📜 _base.scss
 ┃ ┣ 📜 _buttons.scss
 ┃ ┣ 📜 _forms.scss
 ┃ ┣ 📜 _typography.scss
 ┃ ┣ 📜 _utilities.scss
 ┃ ┣ 📜 _responsive.scss
 ┃ ┗ 📜 _animations.scss
 ┗ 📂 templates
   ┣ 📂 homepage
   ┃ ┗ 📜 homepage.scss
   ┣ 📂 nom_du_template
   ┃ ┗ 📜 nom_du_template.scss
```

## Ajout d'un nouveau fichier de style commun à tous les templates

* créer un fichier `_mon_fichier.scss` dans le dossier `public/assets/website/styles/common`
* l'importer dans le fichier `public/assets/styles/app.scss` en utilisant la directive `@import '_mon_fichier';`

## Ajout d'un fichier de style spécifique à un template

* créer un fichier `nom_du_template.scss` dans le dossier `public/assets/website/styles/templates/nom_du_template`
* l'importer dans le fichier **TWIG** du template dans le block `{% block style %}{% endblock %}`

## Compilation des fichiers SCSS (ajouter l'option `--watch` pour compiler à chaque modification)

### Compiler une fois

* `npm run build`

### Compiler en continu (mode watch)

* `npm run watch`
