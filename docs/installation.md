# Installation

⬅️ [Index](README.md)

## 1 - Composer

```bash
composer require otd/sudcms-config-bundle
```

## 2 - Configuration

### 2.1 - Bundle

#### 2.1.1 - Ajout du bundle

Ajouter le bundle dans le fichier ```./config/bundles.php``` si il n'existe pas :

```php
Otd\SudcmsConfigBundle\OtdSudcmsConfigBundle::class => ['all' => true],
```

#### 2.1.2 - Ajout des routes

Ajouter la configuration suivante dans le fichier ```./config/packages/sulu_admin.yaml``` si elle n'existe pas :

```yaml
otd_sudcms_config_api:
    resource: "@OtdSudcmsConfigBundle/config/routing_api.yml"
    type: rest
    prefix: /admin/api
```

Ajouter la configuration suivante dans le fichier ```./config/routes.yaml``` si elle n'existe pas :

```yaml
otd_sudcms_config:
    resource: '@OtdSudcmsConfigBundle/src/Controller/'
    type: annotation
```

#### 2.1.3 - Ajout du firewall

Ajouter la configuration suivante dans le fichier ```./config/packages/security.yaml``` si elle n'existe pas :

```yaml
firewalls:
    composer:
        pattern: ^/composer
        stateless: true
        provider: sulu
        custom_authenticators:
            - otd_sudcms_config.security.composer_token_authenticator
```

### 2.2 - Webspace

Ajouter la configuration suivante dans le fichier ```./config/webspaces/website.xml``` si elle n'existe pas :

```xml

<default-templates>
    <default-template type="page">content</default-template>
</default-templates>

<navigation>
<contexts>
    <context key="main">
        <meta>
            <title lang="fr">Menu haut</title>
            <title lang="en">Top navigation</title>
        </meta>
    </context>
    <context key="footer_left">
        <meta>
            <title lang="fr">Menu bas gauche</title>
            <title lang="en">Footer navigation Left</title>
        </meta>
    </context>
    <context key="footer_right">
        <meta>
            <title lang="fr">Menu bas droite</title>
            <title lang="en">Footer navigation Right</title>
        </meta>
    </context>
</contexts>
</navigation>
```

### 2.3 - Tailwind

Ajouter la configuration suivante dans le fichier ```./tailwind.config.js``` si elle n'existe pas :

```javascript
module.exports = {
    content: [
        "./vendor/otd/**/templates/**/*.twig",
    ],
}
```

### 2.4 - Twig

Ajouter la configuration suivante dans le fichier ```./templates/base.html.twig``` si elle n'existe pas :

#### 2.4.1 - Dans la balise ```<head>``` :

```html
{# Création des variables CSS depuis les couleurs insérées en BO #}
<style>
    :root {
    {
    % for colors in website_settings() . colors %
    }

        -- {
        {
            colors.name
        }
        }: {
    {
        colors.hexadecimalColor
    }
    };
    {
    % endfor %
    }
    }
</style>

{# Chargement des FONTS GOOGLE insérées depuis le BO #}
{% if website_settings().googleFonts and website_settings().googleFonts|length > 0 %}
{% set allFonts = '' %}
{% for font in website_settings().googleFonts %}
{% if loop.first %}
{% set allFonts = allFonts ~ font.googleApiFontFamily %}
{% else %}
{% set allFonts = allFonts ~ '&family=' ~ font.googleApiFontFamily %}
{% endif %}
{% endfor %}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family={{ allFonts }}&display=swap" rel="stylesheet">
{% endif %}

{# Chargement du CSS associé aux FONTS GOOGLE insérées depuis le BO #}
{% if website_settings().fonts and website_settings().fonts|length > 0 %}
<style>
    {
    %
    for
    font
    in
    website_settings
    (
    )
    .
    fonts
    %
    }
    . {
    {
        font.cssClass
    }
    }

    {
        font-family: '{{ font.fontFamily }}', sans-serif
    ;
        font-weight:
    {
    {
    font.fontWeight

    }
    }
    ;
        font-style:
    {
    {
    font.fontStyle

    }
    }
    ;
    }
    {
    %
    endfor
    %
    }
</style>
{% endif %}
```

#### 2.4.2 - Dans la balise ```<header>``` :

```html
{% block header %}
{% include '@OtdSudcmsConfig/common/menu/_menu_full_screen.html.twig' %}
{% endblock %}
```

#### 2.4.3 - Dans la balise ```<footer>``` :

```html
{% block footer %}
{% include '@OtdSudcmsConfig/common/footer/_footer.html.twig' %}
{% endblock %}
```

### 2.5 - JS

Ajouter la configuration suivante dans le fichier ```./assets/admin/package.json``` si elle n'existe pas :

```json
"dependencies": {
"sulu-otd-sudcms-config-bundle": "file:../../vendor/otd/sudcms-config-bundle/public/js"
}
```

Ajouter la configuration suivante dans le fichier ```./assets/admin/app.js``` si elle n'existe pas :

```javascript
import 'sulu-otd-sudcms-config-bundle';
```

Ajouter la configuration suivante dans le fichier ```./assets/controllers.json``` si elle n'existe pas :

```json
{
    "controllers": {
        "@otd/sudcms-config-bundle": {
            "menu": {
                "enabled": true,
                "fetch": "lazy"
            }
        }
    }
}

Aller dans le dossier ```./assets/admin``` et lancer les commandes: ```bash
rm -r node_modules/
```

### 2.6 - Styles

Ajouter la configuration suivante dans le fichier ```./assets/styles/app.Scss``` si elle n'existe pas :

```scss
@import "@otd/sudcms-config-bundle/styles/app";
```

### 2.7 - Environment

Configurer les LOCALES et les CATEGORIES dans le fichier ```./.env``` (ou ```./.env.local```) pour le chargement des
fixtures.
<br>Exemple :

```env
# FIXTURES -->
# Ces paramètres sont utilisés pour les fixtures de données des bundles SUDCMS

## LOCALES
### Les locales disponibles sur le FRONT du site
LOCALES=fr,en
### La locale par défaut
DEFAULT_LOCALE=fr

## CATEGORIES
### Les catégories disponibles correspondent aux modules : news, events
CATEGORIES=news,events,address_book

#<-- FIXTURES
```

### 2.8 - Build

```bash
npm install
```

```bash
npm run build
```

Aller dans le dossier racine et lancer les commandes :

```bash
npm install --force
```

```bash
npm run build
```

### 2.9 - Base de données

Lancer la commande :

```bash
php bin/console sudcms:install-project
```
