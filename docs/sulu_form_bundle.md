# Configuration du SuluFormBundle

⬅️ [Index](README.md)

## 1 - Templates

Editer le fichier `config/packages/suu_form.yaml` pour ajouter la configuration des templates Sudcms :

```yaml
sulu_form:
    #   csrf_protection: true # requires additional changes see: https://github.com/sulu/SuluFormBundle/blob/2.4.0/Resources/doc/csrf.md
    mail:
        from: "%env(SULU_ADMIN_EMAIL)%"
        to: "%env(SULU_ADMIN_EMAIL)%"
        sender: "%env(SULU_ADMIN_EMAIL)%"
        helper: "mailer"
        templates:
            notify: '@OtdSudcmsConfig/mails/dynamic-notify.html.twig'
            notify_plain_text: '@OtdSudcmsConfig/mails/dynamic-notify-plain-text.html.twig'
            customer: '@OtdSudcmsConfig/mails/dynamic-customer.html.twig'
            customer_plain_text: '@OtdSudcmsConfig/mails/dynamic-customer-plain-text.html.twig'
    media:
        protected: true
    sendinblue_api_key: "%env(BREVO_API_KEY)%"

```

## 2 - Bloc form

Ajouter le bloc `form` dans la liste des blocs disponibles (
voir [Personnaliser les blocs utilisables](custom_dislay_blocks.md)).
