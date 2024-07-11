# Configuration du bundle pour BREVO

⬅️ [Gestion des formulaires](../front_forms.md)

* ## ***IMPORTANT : Modification spéciques pour faire fonctionner BREVO avec le SuluFormBundle***

Le bundle SuluFormBundle est actuellement compatible avec l'API ***SendinBlue***. Pour le rendre compatible avec
***BREVO***, il est nécessaire de modifier quelques fichiers du bundle.

- Remplacer à la ligne 200 dans le
  fichier ```vendor/sulu/form-bundle/DependencyInjection/SuluFormExtension.php``` :
    - ```if (!\class_exists(\SendinBlue\Client\Configuration::class)) {```
    - par
    - ```if (!\class_exists(\Brevo\Client\Configuration::class)) {```
- Remplacer à la ligne 14 dans le fichier ```vendor/sulu/form-bundle/Dynamic/Helper/SendinblueListSelect.php``` :
    - ```use SendinBlue\Client\Api\ContactsApi;```
    - par
    - ```use Brevo\Client\Api\ContactsApi;```
    - et à la ligne 15 :
    - ```use SendinBlue\Client\Configuration;```
    - par
    - ```use Brevo\Client\Configuration;```
- Remplacer à la ligne 14 dans le
  fichier ```vendor/sulu/form-bundle/Dynamic/Helper/SendinblueMailTemplateSelect.php``` :
    - ```use SendinBlue\Client\Api\TransactionalEmailsApi;```
    - par
    - ```use Brevo\Client\Api\TransactionalEmailsApi;```
    - et à la ligne 15 :
    - ```use SendinBlue\Client\Configuration;```
    - par
    - ```use Brevo\Client\Configuration;```
- Remplacer à la ligne 15 dans le
  fichier ```vendor/sulu/form-bundle/Event/SendinblueListSubscriber.php``` :
    - ```use SendinBlue\Client\Api\ContactsApi;```
    - par
    - ```use Brevo\Client\Api\ContactsApi;```
    - et à la ligne 16 :
    - ```use SendinBlue\Client\Configuration;```
    - par
    - ```use Brevo\Client\Configuration;```
    - et à la ligne 17 :
    - ```use SendinBlue\Client\Model\CreateDoiContact;```
    - par
    - ```use Brevo\Client\Model\CreateDoiContact;```

* ## Mise en place de l'API BREVO

Pour mettre en place l'API BREVO, il est nécessaire d'ajouter la clé d'API dans le fichier ```.env.local``` sur la
variable
```BREVO_API_KEY```.
Il est également nécessaire d'ajouter le SMTP de BREVO dans le fichier ```.env.local``` sur la
variable ```MAILER_DSN```.
