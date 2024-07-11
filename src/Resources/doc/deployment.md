## DÉPLOIEMENT EN LOCAL

⬅️ [Index](README.md)

- **Avant ouverture du projet dans l'IDE :**
    - Vérifier la version de PHP du projet dans le fichier ```composer.json```
    - Vérifier la version PHP de votre PC
    - Si elles diffèrent, changer la version sur votre PC (**relancer l'IDE si il a été ouvert**)
    - Dupliquer le fichier ```.env.local.back``` en ```.env.local``` à la racine du projet

- **Après ouverture du projet dans l'IDE :**
    - Dans les Settings de IntelliJ :
        - Activer le langage SYMFONY dans ```Languages & Frameworks / PHP / Symfony``` et
          cocher ```Enable Plugin for this project```
        - Aller dans ```Tools / Action on Save``` et cocher ```Reformat code```, ```Optimize imports```
        - Configurer le [Webspace](webspace_first_settings.md)
        - Dans le fichier ```.env.local```, configurer l'accès à la BDD
        - Dans le terminal, lancer les commandes :
            - ```composer install``` : installation des vendors
            - Lancer les commandes suivantes afin de créer la BDD et de mettre à jour les tables :
                - ```php bin/console doctrine:database:create```
                - ```php bin/console doctrine:schema:update --force```
            - ```npm install``` : installation des dépendances
            - ```php bin/adminconsole sulu:build dev``` : installation des données de démo (avec utilisateur admin:
              admin, pour ne pas avoir l'utilisateur admin, utiliser la
              commande ```php bin/adminconsole sulu:build prod```)
            - ```php bin/console sulu:admin:download-language``` : installation des traductions de l'admin
            - ```php bin/adminconsole sulu:admin:update-build``` : build de l'admin
            - ```npm run build``` : build du front
            - ```symfony serve``` : lancer le projet en local

- ### ***IMPORTANT : Modification spéciques pour faire fonctionner BREVO avec le SuluFormBundle***
    - Voir [Configuration avec BREVO](front/forms/form_brevo_config.md)
