# Personnaliser les blocs utilisables

⬅️ [Index](README.md)

## 1 - Informations

Les blocs disponibles sont :

- contact
- document
- form (non disponible par défaut car dépend du bundle SuluFormBundle, doit être ajouté au projet manuellement, voir
  solution ci-dessous)
- gallery
- key_figures
- linked_pages
- location
- text
- text_images

Par défaut, un projet incluant le bundle aura accès à tous les blocs (sauf `form`).

## 2 - Personnalisation

### 2.1 - XML

#### 2.1.1 - Blocs

Créer dans `config/templates/fragments` le fichier `blocks.xml` et y insérer uniquement les blocs souhaités.

Exemple avec l'ajout du bloc `form` et le retrait du bloc `location` (attention de bien ajouté le SuluFormBundle pour le
que le block `form` soit pris en charge) :

```xml
<?xml version="1.0" ?>
<properties xmlns="http://schemas.sulu.io/template/template"
            xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
            xmlns:xi="http://www.w3.org/2001/XInclude"
            xsi:schemaLocation="http://schemas.sulu.io/template/template http://schemas.sulu.io/template/template-1.0.xsd">

    <block name="blocks" default-type="text" minOccurs="0" visibleCondition="id">
        <meta>
            <title>sudcms.content</title>
        </meta>

        <params>
            <param name="add_button_text">
                <meta>
                    <title>sudcms.add_block</title>
                </meta>
            </param>
        </params>

        <types>
            <type ref="key_figures"/>
            <type ref="contacts"/>
            <type ref="document"/>
            <type ref="form"/>
            <type ref="gallery"/>
            <type ref="linked_pages"/>
            <type ref="text"/>
            <type ref="text_images"/>
        </types>
    </block>
</properties>
```

#### 2.1.2 - Pages

Créer dans `config/templates/pages` les xml des templates que vous voulez personnaliser.

Exemple pour le template de pages par défaut `page.xml`, reprendre le même template que celui du Bundle mais en
remplaçant le fichier inclus pour la gestion des blocs par celui créé précédemment :

```xml
<?xml version="1.0" ?>
<template xmlns="http://schemas.sulu.io/template/template"
          xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
          xmlns:xi="http://www.w3.org/2001/XInclude"
          xsi:schemaLocation="http://schemas.sulu.io/template/template http://schemas.sulu.io/template/template-1.0.xsd">

    <key>page</key>

    <view>@OtdSudcmsConfig/pages/page</view>
    <controller>Otd\SudcmsConfigBundle\Controller\Website\ContentController::indexAction</controller>
    <cacheLifetime>604800</cacheLifetime>

    <meta>
        <title>Page</title>
    </meta>

    <properties>
        <xi:include href="../../../vendor/otd/sudcms-config-bundle/config/templates/fragments/header.xml" xpointer="xmlns(sulu=http://schemas.sulu.io/template/template)
                              xpointer(/sulu:properties/sulu:property)"/>

        <xi:include href="../fragments/blocks.xml" xpointer="xmlns(sulu=http://schemas.sulu.io/template/template)
                              xpointer(/sulu:properties/sulu:block[@name='blocks'])"/>
    </properties>
</template>
```

Exemple pour le template d'une actualité `news_card.xml`, inclure les propriétés du template du bundle et remplacer
uniquement la section des blocs :

```xml
<?xml version="1.0" ?>
<template xmlns="http://schemas.sulu.io/template/template"
          xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
          xmlns:xi="http://www.w3.org/2001/XInclude"
          xsi:schemaLocation="http://schemas.sulu.io/template/template http://schemas.sulu.io/template/template-1.0.xsd">

    <key>news_card</key>

    <view>@OtdSudcmsConfig/pages/news_card</view>
    <controller>Sulu\Bundle\WebsiteBundle\Controller\DefaultController::indexAction</controller>
    <cacheLifetime>604800</cacheLifetime>

    <meta>
        <title>sudcms.news.card</title>
    </meta>

    <properties>
        <xi:include href="../../../vendor/otd/sudcms-config-bundle/config/templates/pages/news_card.xml"
                    xpointer="xmlns(sulu=http://schemas.sulu.io/template/template)xpointer(/sulu:template/sulu:properties/*)"/>

        <section name="" visibleCondition="id">
            <properties>
                <xi:include href="../fragments/blocks.xml" xpointer="xmlns(sulu=http://schemas.sulu.io/template/template)
                              xpointer(/sulu:properties/sulu:block[@name='blocks'])"/>
            </properties>
        </section>
    </properties>
</template>
```

### 2.2 - YAML

Créer le fichier `config/packages/sulu_core.yaml` et indiquer l'emplacement des blocs :

```yaml
sulu_core:
    content:
        structure:
            paths:
                blocks:
                    path: '%kernel.project_dir%/vendor/otd/sudcms-config-bundle/config/templates/blocks'
                    type: block
```
