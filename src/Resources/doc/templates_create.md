## Création d'un template

> **_NOTE :_** Tous les templates commun doivent se trouver dans le dossier ```templates/pages```. Dans le cas d'un
> template spécifique à un site en multisite, se référer à la
> documentation [Templates spécifiques](multisite_specific_templates.md).

- **Création du fichier de configuration XML du template :**
    - Dans le dossier ```templates/pages```, créer le fichier ```<nom-du-template>.xml``` (le nom doit être unique
      et correspondre à sa KEY).
    - Son contenu doit toujours avoir au minimum :
        ```xml
          <?xml version="1.0" ?>
          <template xmlns="http://schemas.sulu.io/template/template"
          xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
          xmlns:xi="http://www.w3.org/2001/XInclude"
          xsi:schemaLocation="http://schemas.sulu.io/template/template http://schemas.sulu.io/template/template-1.0.xsd">
              
              <key>nom-du-template</key><!-- KEY du template (doit être unique) -->
              
              <view>pages/nom_du_template</view><!-- Chemin vers le template TWIG sans l'extension -->
              <controller>Sulu\Bundle\WebsiteBundle\Controller\DefaultController::indexAction</controller><!-- Controller par défaut -->
              <cacheLifetime>86400</cacheLifetime><!-- Durée de vie du cache en secondes -->
              
              <meta>
                  <!-- Titre du template en FR et en EN -->
                  <title lang="fr">Page d'accueil</title>
                  <title lang="en">Homepage</title>
              </meta>
              
              <properties>
                  <!-- Récupère les éléments pour composer l'entête (Titre + Permalien) -->
                  <xi:include href="fragments/header.xml" xpointer="xmlns(sulu=http://schemas.sulu.io/template/template)
                                xpointer(/sulu:properties/sulu:property[@name='title'])"/>
                  <xi:include href="fragments/header.xml" xpointer="xmlns(sulu=http://schemas.sulu.io/template/template)
                                xpointer(/sulu:properties/sulu:property[@name='url'])"/>
              </properties>
          </template>
        ```
    - Créer le fichier TWIG associé dans le dossier ```templates/pages``` avec le
      nom ```<nom_du_template>.html.twig``` :
        ```twig
          {% extends 'base.html.twig' %}
              
          {% block content %}
                <h1>{{ content.title }}</h1>
          {% endblock %}
        ```
    - Pour ajouter d'autres propriétés, se référer à la documentation de Sulu :
        - [Propriétés](https://docs.sulu.io/en/2.5/reference/content-types/index.html#content-type-reference)
