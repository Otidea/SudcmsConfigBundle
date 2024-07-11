# Gestion des images

⬅️ [Index](../README.md)

Les images sont gérées dynamiquement dans le back-office de SudCMS grâce au
bundle [SuluMediaBundle](https://docs.sulu.io/en/latest/bundles/media/index.html). Pour ajouter une
image, il suffit de se rendre dans le menu `Média` et de cliquer sur le bouton `Charger un fichier`.

Le bundle prend en compte différents formats de fichiers : `jpg`, `jpeg`, `png`, `gif`, `svg`, `webp`...

## Configuration des formats d'images

Editer le fichier `config/packages/sulu_media.yaml` pour ajouter les formats d'images souhaités :

```yaml
sulu_media:
  adapter: 'auto'
  upload:
    max_filesize: 256 # Taille maximale des fichiers en Mo
    blocked_file_types: # Types de fichiers bloqués à l'upload basé sur le MIME type (liste blanche)
      - video/x-flv
      - video/mp4
      - video/MP2T
      - video/3gpp
      - video/quicktime
      - video/x-msvideo
      - video/x-ms-wmv
      - ...
```

## Collections d'images et sécurité

Le bundle fonctionne comme un gestionnaire de fichiers classique, il est possible de créer des collections.
Il est possible d'attribuer des droits d'accès à une collection pour un groupe d'utilisateurs.
[Pour plus d'informations](https://docs.sulu.io/en/latest/bundles/media/security.html)

