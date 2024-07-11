# Surcharge des formulaires Sulu

⬅️ [Index](../README.md)

Les formulaires Sulu sont gérés dans les bundles, généralement dans le dossier `Resources/config/forms` du projet. Ils
sont au format XMl.
<br>
Pour les surcharger, il est possible de les copier dans le dossier `config/forms` du projet et de les modifier.

## Inclure un formulaire Sulu dans le formulaire de surcharge

Pour inclure un formulaire Sulu dans un formulaire de surcharge, il est possible d'utiliser la
propriété `xmlns:xi="http://www.w3.org/2001/XInclude"` dans le fichier de configuration du formulaire de surcharge.
Bien vérifier la validité du chemin du fichier à inclure.

Exemple :

```xml
<?xml version="1.0" ?>
<form xmlns="http://schemas.sulu.io/template/template"
      xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
      xmlns:xi="http://www.w3.org/2001/XInclude"
      xsi:schemaLocation="http://schemas.sulu.io/template/template http://schemas.sulu.io/template/form-1.0.xsd"
>
</form>
```

Il est ensuite possible d'inclure un formulaire Sulu ou une partie seulement dans le formulaire de surcharge en
utilisant la balise `xi:include`.

Exemple :

```xml
<?xml version="1.0" ?>
<form xmlns="http://schemas.sulu.io/template/template"
      xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
      xmlns:xi="http://www.w3.org/2001/XInclude"
      xsi:schemaLocation="http://schemas.sulu.io/template/template http://schemas.sulu.io/template/form-1.0.xsd"
>
    <key>contact_details</key>

    <properties>
        <!-- Inclus la section "avatar" du formulaire Sulu -->
        <xi:include
                href="../../vendor/sulu/sulu/src/Sulu/Bundle/ContactBundle/Resources/config/forms/contact_details.xml"
                xpointer="xmlns(sulu=http://schemas.sulu.io/template/template)xpointer(/sulu:form/sulu:properties/sulu:section[@name='avatar'])"/>

        <!-- Inclus la section "contact" du formulaire Sulu -->
        <section name="contact" colspan="8">
            <properties>
                <!-- Inclus les "propriétés" de la section contact du formulaire Sulu -->
                <xi:include
                        href="../../vendor/sulu/sulu/src/Sulu/Bundle/ContactBundle/Resources/config/forms/contact_details.xml"
                        xpointer="xmlns(sulu=http://schemas.sulu.io/template/template)xpointer(/sulu:form/sulu:properties/sulu:section[@name='contact']/sulu:properties/*)"/>

                <!-- Modifie la propriété "bankAccounts" du formulaire Sulu pour la rendre invisible -->
                <property name="bankAccounts" type="bankAccounts" visibleCondition="isCode == true"/>

                <!-- Modifie les propriétés "tags" et "categories" du formulaire Sulu pour les rendre invisible -->
                <section name="taxonomies">
                    <properties>
                        <property name="tags" type="tag_selection" visibleCondition="isCode == true"/>
                        <property name="categories" type="category_selection" visibleCondition="isCode == true"/>
                    </properties>
                </section>
            </properties>
        </section>
    </properties>
</form>
```

Le nom et la clé du formulaire de surcharge doivent être identiques à ceux du formulaire Sulu pour que la surcharge
fonctionne.

Il est également possible d'ajouter des champs supplémentaires dans le formulaire de surcharge.

Exemple :

```xml
<?xml version="1.0" ?>
<form xmlns="http://schemas.sulu.io/template/template"
      xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
      xmlns:xi="http://www.w3.org/2001/XInclude"
      xsi:schemaLocation="http://schemas.sulu.io/template/template http://schemas.sulu.io/template/form-1.0.xsd"
>
    <key>contact_details</key>

    <properties>
        <!-- Inclus la section "avatar" du formulaire Sulu -->
        <xi:include
                href="../../vendor/sulu/sulu/src/Sulu/Bundle/ContactBundle/Resources/config/forms/contact_details.xml"
                xpointer="xmlns(sulu=http://schemas.sulu.io/template/template)xpointer(/sulu:form/sulu:properties/sulu:section[@name='avatar'])"/>

        <!-- Inclus la section "contact" du formulaire Sulu -->
        <section name="contact" colspan="8">
            <properties>
                <!-- Inclus les "propriétés" de la section contact du formulaire Sulu -->
                <xi:include
                        href="../../vendor/sulu/sulu/src/Sulu/Bundle/ContactBundle/Resources/config/forms/contact_details.xml"
                        xpointer="xmlns(sulu=http://schemas.sulu.io/template/template)xpointer(/sulu:form/sulu:properties/sulu:section[@name='contact']/sulu:properties/*)"/>

                <!-- Ajoute un champ "nickname" dans la section contact du formulaire de surcharge -->
                <property name="nickname" type="text_line">
                    <meta>
                        <title lang="fr">Surnom</title>
                        <title lang="en">Nickname</title>
                    </meta>
                </property>
            </properties>
        </section>
    </properties>
</form>
```
