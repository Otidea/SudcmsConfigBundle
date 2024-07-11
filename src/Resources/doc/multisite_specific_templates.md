## Templates spécifiques

> **_NOTE :_** Cette partie concerne seulement les sites en multisite et ayant des templates spécifiques.

- **Création des dossiers et fichiers :**
    - Créer un dossier nommé comme la clé du site dans le dossier dans ```config/templates/sites```, puis créer les
      fichiers XML de configuration des templates dans ce dossier. Les templates doivent-être exclus des
      autres sites dans le fichier ```<nom_du_site>.xml``` (voir ci-dessus).
    - Créer un dossier du même nom dans le dossier dans ```templates/sites```, puis créer les templates TWIG dans ce
      dossier.
- **Modification des fichiers :**
    - Modifier le fichier ```config/packages/sulu_core.yaml``` en ajoutant la ligne suivante dans la
      section ```sulu_core:``` :

        ```yaml
        sulu_core:
            # ...
            content:
                # ...
                structure:
                    # ...
                    paths:
                    # ...
                        page_<nom_du_site>: # Si le site possède des templates spécifiques pour les pages ou modules
                            path: '%kernel.project_dir%/config/templates/sites/<nom_du_site>'
                            type: page
                        home_<nom_du_site>: # Si le site possède un template spécifique pour la page d'accueil
                            path: '%kernel.project_dir%/config/templates/sites/<nom_du_site>'
                            type: home
        ```
- **Se référer à la documentation de Sulu pour la création des templates spécifiques :**
    - [Création de templates spécifiques](https://docs.sulu.io/en/2.5/book/templates.html#creating-a-page-template)
