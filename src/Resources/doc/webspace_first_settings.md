# Première configuration du Webspace

⬅️ [Déploiement](deployment.md)

- Dans le dossier ```config/webspaces```, éditer le fichier ```website.xml``` et effectuer les remplacements suivants :
  - Configuration du projet :
  ```xml
  <name>website.com</name><!-- Domaine du site -->
  <key>website</key><!-- Clé du site (doit être unique) -->
  ```
  - Configuration des langues :
  ```xml
  <localizations>
    <!-- See: http://docs.sulu.io/en/latest/book/localization.html how to add new localizations -->
    <localization language="fr" default="true"/><!-- Langue par défaut -->
    <localization language="en" default="false"/><!-- Ajouter autant de langues que souhaité -->
  </localizations>
  ```
  - Configuration des templates :
  ```xml
  <default-templates>
    <default-template type="page">default-page</default-template>
    <default-template type="home">otidea-homepage</default-template>
  </default-templates>
  ```
  - Configuration des menus de navigation par langue :
  ```xml
  <navigation>
    <contexts>
        <context key="main">
            <meta>
                <title lang="fr">Menu de navigation</title>
                <title lang="en">Main Navigation</title>
            </meta>
        </context>
    </contexts>
  </navigation>
  ```
  - Configuration des domaines :<br>
    Un projet peut avoir plusieurs noms de domaines. Dans la section ```<portals>```, ajouter autant de blocs ```<portal>``` que de domaines à configurer.
  ```xml
    <portals>
        <portal>
            <name>otidea.com</name>
            <key>otidea</key>
        
            <environments>
                <environment type="prod">
                    <urls>
                        <url>{host}/{localization}</url>
                    </urls>
                </environment>
                <environment type="stage">
                    <urls>
                        <url>{host}/{localization}</url>
                    </urls>
                </environment>
                <environment type="test">
                    <urls>
                        <url>{host}/{localization}</url>
                    </urls>
                </environment>
                <environment type="dev">
                    <urls>
                        <url>{host}/{localization}</url>
                    </urls>
                    <custom-urls>
                        <custom-url>site1.local/*</custom-url>
                    </custom-urls>
                </environment>
            </environments>
        </portal>
    </portals>
  ```

- **Se référer à la documentation de Sulu pour la configuration du webspace :**
    - [Configuration des webspaces](https://docs.sulu.io/en/2.5/book/webspaces.html#setup-a-webspace)
