<?php

namespace Otd\SudcmsConfigBundle\Admin;

use Otd\SudcmsConfigBundle\Entity\Account;
use Otd\SudcmsConfigBundle\Entity\Contact;
use Sulu\Bundle\AdminBundle\Admin\Admin;
use Sulu\Bundle\AdminBundle\Admin\View\ToolbarAction;
use Sulu\Bundle\AdminBundle\Admin\View\ViewBuilderFactoryInterface;
use Sulu\Bundle\AdminBundle\Admin\View\ViewCollection;
use Sulu\Bundle\ContactBundle\Admin\ContactAdmin;
use Sulu\Component\Webspace\Manager\WebspaceManagerInterface;

class ContactExtensionAdmin extends Admin
{
    public const CONTACT_FORM_VIEW_MENU_SEO = 'otd_sudcms_config.contact_seo.form';
    public const CONTACT_FORM_VIEW_MENU_EXCERPT = 'otd_sudcms_config.contact_excerpt.form';
    public const CONTACT_FORM_VIEW_MENU_CONTENT = 'otd_sudcms_config.contact_content.form';
    public const ACCOUNT_FORM_VIEW_MENU_SEO = 'otd_sudcms_config.account_seo.form';
    public const ACCOUNT_FORM_VIEW_MENU_EXCERPT = 'otd_sudcms_config.account_excerpt.form';
    public const ACCOUNT_FORM_VIEW_MENU_CONTENT = 'otd_sudcms_config.account_content.form';

    public function __construct(
        private readonly ViewBuilderFactoryInterface $viewBuilderFactory,
        private readonly WebspaceManagerInterface $webspaceManager,
    ) {
    }

    public function configureViews(ViewCollection $viewCollection): void
    {
        $locales = $this->webspaceManager->getAllLocales();

        if ($viewCollection->has('sulu_contact.contact_edit_form.details')) {
            $contactDetailsFormView = $viewCollection->get('sulu_contact.contact_edit_form.details')->getView();

            $viewCollection->add(
                $this->viewBuilderFactory
                    ->createPreviewFormViewBuilder(static::CONTACT_FORM_VIEW_MENU_CONTENT, '/content/:locale')
                    ->setResourceKey(Contact::RESOURCE_KEY_CONTENT)
                    ->setFormKey(Contact::FORM_KEY_CONTENT)
                    ->setTabTitle('sulu_page.content')
                    ->addLocales($locales)
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setTabOrder($contactDetailsFormView->getOption('tabOrder') + 1)
                    ->setParent(ContactAdmin::CONTACT_EDIT_FORM_VIEW)
            );

            $viewCollection->add(
                $this->viewBuilderFactory
                    ->createFormViewBuilder(static::CONTACT_FORM_VIEW_MENU_SEO, '/seo/:locale')
                    ->setResourceKey(Contact::RESOURCE_KEY_SEO)
                    ->setFormKey(Contact::FORM_KEY_SEO)
                    ->setTabTitle('sulu_page.seo')
                    ->addLocales($locales)
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setTabOrder($contactDetailsFormView->getOption('tabOrder') + 2)
                    ->setParent(ContactAdmin::CONTACT_EDIT_FORM_VIEW)
            );

            $viewCollection->add(
                $this->viewBuilderFactory
                    ->createFormViewBuilder(static::CONTACT_FORM_VIEW_MENU_EXCERPT, '/excerpt/:locale')
                    ->setResourceKey(Contact::RESOURCE_KEY_EXCERPT)
                    ->setFormKey(Contact::FORM_KEY_EXCERPT)
                    ->setTabTitle('sulu_page.excerpt')
                    ->addLocales($locales)
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setTabOrder($contactDetailsFormView->getOption('tabOrder') + 3)
                    ->setParent(ContactAdmin::CONTACT_EDIT_FORM_VIEW)
            );
        }

        if ($viewCollection->has('sulu_contact.account_edit_form.details')) {
            $contactDetailsFormView = $viewCollection->get('sulu_contact.account_edit_form.details')->getView();

            $viewCollection->add(
                $this->viewBuilderFactory
                    ->createPreviewFormViewBuilder(static::ACCOUNT_FORM_VIEW_MENU_CONTENT, '/content/:locale')
                    ->setResourceKey(Account::RESOURCE_KEY_CONTENT)
                    ->setFormKey(Account::FORM_KEY_CONTENT)
                    ->setTabTitle('sulu_page.content')
                    ->addLocales($locales)
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setTabOrder($contactDetailsFormView->getOption('tabOrder') + 1)
                    ->setParent(ContactAdmin::ACCOUNT_EDIT_FORM_VIEW)
            );

            $viewCollection->add(
                $this->viewBuilderFactory
                    ->createFormViewBuilder(static::ACCOUNT_FORM_VIEW_MENU_SEO, '/seo/:locale')
                    ->setResourceKey(Account::RESOURCE_KEY_SEO)
                    ->setFormKey(Account::FORM_KEY_SEO)
                    ->setTabTitle('sulu_page.seo')
                    ->addLocales($locales)
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setTabOrder($contactDetailsFormView->getOption('tabOrder') + 2)
                    ->setParent(ContactAdmin::ACCOUNT_EDIT_FORM_VIEW)
            );

            $viewCollection->add(
                $this->viewBuilderFactory
                    ->createFormViewBuilder(static::ACCOUNT_FORM_VIEW_MENU_EXCERPT, '/excerpt/:locale')
                    ->setResourceKey(Account::RESOURCE_KEY_EXCERPT)
                    ->setFormKey(Account::FORM_KEY_EXCERPT)
                    ->setTabTitle('sulu_page.excerpt')
                    ->addLocales($locales)
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setTabOrder($contactDetailsFormView->getOption('tabOrder') + 3)
                    ->setParent(ContactAdmin::ACCOUNT_EDIT_FORM_VIEW)
            );
        }
    }

    public static function getPriority(): int
    {
        return ContactAdmin::getPriority() - 1;
    }
}
