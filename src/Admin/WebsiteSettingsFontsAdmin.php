<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Admin;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFonts;
use Sulu\Bundle\AdminBundle\Admin\Admin;
use Sulu\Bundle\AdminBundle\Admin\Navigation\NavigationItemCollection;
use Sulu\Bundle\AdminBundle\Admin\View\ToolbarAction;
use Sulu\Bundle\AdminBundle\Admin\View\ViewBuilderFactoryInterface;
use Sulu\Bundle\AdminBundle\Admin\View\ViewCollection;
use Sulu\Component\Security\Authorization\PermissionTypes;
use Sulu\Component\Security\Authorization\SecurityCheckerInterface;

class WebsiteSettingsFontsAdmin extends Admin
{
    // Clé du formulaire XML
    final public const LIST_KEY = 'website_settings_fonts';

    // Clé du formulaire XML
    final public const FORM_KEY = 'website_settings_fonts_details';

    final public const LIST_VIEW = 'otd_sudcms_config.website_settings.fonts_list';

    final public const ADD_FORM_VIEW = 'otd_sudcms_config.website_settings.fonts_add_form';

    final public const EDIT_FORM_VIEW = 'otd_sudcms_config.website_settings.fonts_edit_form';

    public function __construct(
        private readonly ViewBuilderFactoryInterface $viewBuilderFactory,
        private readonly SecurityCheckerInterface $securityChecker,
    ) {
    }

    public function configureNavigationItems(NavigationItemCollection $navigationItemCollection): void
    {
    }

    public function configureViews(ViewCollection $viewCollection): void
    {
        if ($this->securityChecker->hasPermission(WebsiteSettingsAdmin::SECURITY_CONTEXT, PermissionTypes::EDIT)) {
            $viewCollection->add(
                $this->viewBuilderFactory
                    ->createViewBuilder(static::LIST_VIEW, '/website-settings/fonts', 'sulu_page.webspace_tabs'),
            );

            $listToolbarActions = [new ToolbarAction('sulu_admin.add'), new ToolbarAction('sulu_admin.delete')];

            $listView = $this->viewBuilderFactory->createListViewBuilder(
                self::LIST_VIEW,
                '/website-settings/fonts',
            )
                ->setResourceKey(WebsiteSettingsFonts::RESOURCE_KEY)
                ->setListKey(self::LIST_KEY)
                ->setTitle('sudcms.website_settings.fonts.')
                ->addListAdapters(['table'])
                ->setAddView(static::ADD_FORM_VIEW)
                ->setEditView(static::EDIT_FORM_VIEW)
                ->addToolbarActions($listToolbarActions);
            $viewCollection->add($listView);

            $addFormView = $this->viewBuilderFactory->createResourceTabViewBuilder(
                self::ADD_FORM_VIEW,
                '/website-settings/fonts/add',
            )
                ->setResourceKey(WebsiteSettingsFonts::RESOURCE_KEY)
                ->setBackView(static::LIST_VIEW);
            $viewCollection->add($addFormView);

            $addDetailsFormView = $this->viewBuilderFactory->createFormViewBuilder(
                self::ADD_FORM_VIEW . '.details',
                '/details',
            )
                ->setResourceKey(WebsiteSettingsFonts::RESOURCE_KEY)
                ->setFormKey(self::FORM_KEY)
                ->setTabTitle('sulu_admin.details')
                ->setEditView(static::EDIT_FORM_VIEW)
                ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                ->setParent(static::ADD_FORM_VIEW);
            $viewCollection->add($addDetailsFormView);

            $editFormView = $this->viewBuilderFactory->createResourceTabViewBuilder(
                static::EDIT_FORM_VIEW,
                '/website-settings/fonts/:id',
            )
                ->setResourceKey(WebsiteSettingsFonts::RESOURCE_KEY)
                ->setBackView(static::LIST_VIEW)
                ->setTitleProperty('title');
            $viewCollection->add($editFormView);

            $formToolbarActions = [
                new ToolbarAction('sulu_admin.save'),
                new ToolbarAction('sulu_admin.delete'),
            ];
            $editDetailsFormView = $this->viewBuilderFactory->createFormViewBuilder(
                static::EDIT_FORM_VIEW . '.details',
                '/details',
            )
                ->setResourceKey(WebsiteSettingsFonts::RESOURCE_KEY)
                ->setFormKey(self::FORM_KEY)
                ->setTabTitle('sulu_admin.details')
                ->addToolbarActions($formToolbarActions)
                ->setParent(static::EDIT_FORM_VIEW);
            $viewCollection->add($editDetailsFormView);
        }
    }

    /**
     * @return mixed[]
     */
    public function getSecurityContexts(): array
    {
        return [];
    }
}
