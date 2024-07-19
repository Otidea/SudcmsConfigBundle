# Usage

⬅️ [Index](README.md)

## 1 - Twig
### 1.1 - Include
Pour inclure un template du bundle dans un template du projet, il suffit d'utiliser la fonction ```include``` de Twig en faisant référence au bundle:
```html
{% include '@OtdSudcmsConfig/blocks/_blocks.html.twig' %}
```

### 1.2 - Extend
Pour étendre un template du bundle dans un template du projet, il suffit d'utiliser la fonction ```extends``` de Twig en faisant référence au bundle:
```html
{% extends '@OtdSudcmsConfig/base.html.twig' %}
```

### 1.3 - Surcharger
Pour surcharger un template du bundle dans un template du projet, il faut créer le répertoire des templates du bundle :
`templates/bundles/OtdSudcmsConfigBundle/` et y ajouter le template à surcharger.

Le template doit être dans le même chemin que le template du bundle.

Exemple : Pour surcharger le template `_hero_section.html.twig` qui se trouve dans le dossier `templates/common/` du bundle, il faut créer le fichier `templates/bundles/OtdSudcmsConfigBundle/common/_hero_section.html.twig`.

Il faut ensuite étendre le template du bundle dans le template du projet avec `@!` :
```html
{% extends '@!OtdSudcmsConfig/common/_hero_section.html.twig' %}

{% block hero_section %}
    Mon contenu
{% endblock %}
```

⚠️ **Attention :** Il faut que le template à surcharger possède des blocs pour pouvoir les surcharger.

ℹ️ **Information :** Pour garder le contenu du block du template d'origine et seulement en ajouter, il faut utiliser la fonction ```parent()``` de Twig :
```html
{% block hero_section %}
    {{ parent() }}
    Mon contenu
{% endblock %}
```

## 2 - XML
### 2.1 Include
Pour inclure un fragment du bundle dans un template du projet, il suffit d'utiliser la balise ```<xi:include>``` en faisant référence au bundle:
```xml
<xi:include
    href="../../../vendor/otd/sudcms-config-bundle/config/templates/fragments/header.xml"
    xpointer="xmlns(sulu=http://schemas.sulu.io/template/template) xpointer(/sulu:properties/sulu:property[@name='title'])"
/>
```

⚠️ **Attention :** Il faut que le fragment à inclure possède la propriété `xmlns:xi="http://www.w3.org/2001/XInclude"` pour pouvoir les inclure.
