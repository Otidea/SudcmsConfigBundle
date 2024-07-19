## Création d'un fragment

> **_NOTE :_** Le fragment est un élément de template qui peut être réutilisé dans plusieurs templates. Il ne peut pas
> être utilisé seul.

- **Création du fichier de configuration XML du template :**
    - Dans le dossier ```templates/pages/fragments```, créer le fichier ```<nom-du-template>.xml``` (le nom doit être
      unique
      et correspondre à sa KEY).
    - Son contenu doit toujours avoir au minimum :
        ```xml
          <?xml version="1.0" ?>
          <properties xmlns="http://schemas.sulu.io/template/template"
            xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
            xsi:schemaLocation="http://schemas.sulu.io/template/template http://schemas.sulu.io/template/template-1.0.xsd">
              
                    <!-- ... Ajouter des propriétées souhaitées ... -->
          </properties>
        ```
    - Les différentes propriétés sont détaillées dans la documentation de Sulu :
        - [Propriétés](https://docs.sulu.io/en/2.5/reference/content-types/index.html#content-type-reference)
    - Le fragment étant utilisé dans un template de page, il n'a pas de TWIG associé, il sera directement skiné dans le
      TWIG du template de page.
