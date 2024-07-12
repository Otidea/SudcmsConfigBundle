<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Admin;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Sulu\Bundle\AdminBundle\Admin\Admin;
use Sulu\Bundle\AdminBundle\Admin\Navigation\NavigationItemCollection;
use Sulu\Bundle\AdminBundle\Admin\View\ToolbarAction;
use Sulu\Bundle\AdminBundle\Admin\View\ViewBuilderFactoryInterface;
use Sulu\Bundle\AdminBundle\Admin\View\ViewCollection;
use Sulu\Component\Security\Authorization\PermissionTypes;
use Sulu\Component\Security\Authorization\SecurityCheckerInterface;

class WebsiteSettingsColorsAdmin extends Admin
{
    // Clé du formulaire XML
    final public const COLORS_LIST_KEY = 'website_settings_colors';

    // Clé du formulaire XML
    final public const COLORS_FORM_KEY = 'website_settings_colors_details';

    final public const COLORS_LIST_VIEW = 'otd_sudcms_config.website_settings.colors_list';

    final public const COLORS_ADD_FORM_VIEW = 'otd_sudcms_config.website_settings.colors_add_form';

    final public const COLORS_EDIT_FORM_VIEW = 'otd_sudcms_config.website_settings.colors_edit_form';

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
        if ($this->securityChecker->hasPermission(WebsiteSettingsColors::SECURITY_CONTEXT, PermissionTypes::EDIT)) {
            $listToolbarActions = [new ToolbarAction('sulu_admin.add'), new ToolbarAction('sulu_admin.delete')];
            $listView = $this->viewBuilderFactory->createListViewBuilder(
                self::COLORS_LIST_VIEW,
                '/website-settings/colors',
            )
                ->setResourceKey(WebsiteSettingsColors::RESOURCE_KEY)
                ->setListKey(self::COLORS_LIST_KEY)
                ->setTitle('sudcms.website_settings.colors')
                ->addListAdapters(['table'])
                ->setAddView(static::COLORS_ADD_FORM_VIEW)
                ->setEditView(static::COLORS_EDIT_FORM_VIEW)
                ->addToolbarActions($listToolbarActions);
            $viewCollection->add($listView);

            $addFormView = $this->viewBuilderFactory->createResourceTabViewBuilder(
                self::COLORS_ADD_FORM_VIEW,
                '/website-settings/colors/add',
            )
                ->setResourceKey(WebsiteSettingsColors::RESOURCE_KEY)
                ->setBackView(static::COLORS_LIST_VIEW);
            $viewCollection->add($addFormView);

            $addDetailsFormView = $this->viewBuilderFactory->createFormViewBuilder(
                self::COLORS_ADD_FORM_VIEW . '.details',
                '/details',
            )
                ->setResourceKey(WebsiteSettingsColors::RESOURCE_KEY)
                ->setFormKey(self::COLORS_FORM_KEY)
                ->setTabTitle('sulu_admin.details')
                ->setEditView(static::COLORS_EDIT_FORM_VIEW)
                ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                ->setParent(static::COLORS_ADD_FORM_VIEW);
            $viewCollection->add($addDetailsFormView);

            // Configure Event Edit View
            $editFormView = $this->viewBuilderFactory->createResourceTabViewBuilder(
                static::COLORS_EDIT_FORM_VIEW,
                '/website-settings/colors/:id',
            )
                ->setResourceKey(WebsiteSettingsColors::RESOURCE_KEY)
                ->setBackView(static::COLORS_LIST_VIEW)
                ->setTitleProperty('title');
            $viewCollection->add($editFormView);

            $formToolbarActions = [
                new ToolbarAction('sulu_admin.save'),
                new ToolbarAction('sulu_admin.delete'),
            ];
            $editDetailsFormView = $this->viewBuilderFactory->createFormViewBuilder(
                static::COLORS_EDIT_FORM_VIEW . '.details',
                '/details',
            )
                ->setResourceKey(WebsiteSettingsColors::RESOURCE_KEY)
                ->setFormKey(self::COLORS_FORM_KEY)
                ->setTabTitle('sulu_admin.details')
                ->addToolbarActions($formToolbarActions)
                ->setParent(static::COLORS_EDIT_FORM_VIEW);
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
