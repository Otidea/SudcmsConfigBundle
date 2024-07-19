## Ajout du système de blocks

> **_NOTE :_** Permet d'ajouter un système de blocks dans un template.

- **Editer les balises ```<properties>``` du fichier XML de configurqtion du te;plqte :**
  ```xml
  <properties>
  <!-- ... Contenu déjà existant ... -->
  <xi:include href="fragments/blocks.xml" xpointer="xmlns(sulu=http://schemas.sulu.io/template/template)
  xpointer(/sulu:properties/sulu:block[@name='blocks'])"/>
  <!-- ... Contenu déjà existant ... -->
  </properties>
  ```
- **Editer le fichier TWIG du template pour ajouter entre les balises ```{% block content %}``` à l'endroit souhaité :**
  ```twig
  {% include 'pages/fragments/blocks.html.twig' %}
  ```
