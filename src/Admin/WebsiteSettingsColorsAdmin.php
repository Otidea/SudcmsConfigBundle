<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Admin;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Sulu\Bundle\AdminBundle\Admin\Admin;
use Sulu\Bundle\AdminBundle\Admin\Navigation\NavigationItemCollection;
use Sulu\Bundle\AdminBundle\Admin\View\ToolbarAction;
use Sulu\Bundle\AdminBundle\Admin\View\ViewBuilderFactoryInterface;
use Sulu\Bundle\AdminBundle\Admin\View\ViewCollection;
use Sulu\Bundle\ReferenceBundle\Infrastructure\Sulu\Admin\View\ReferenceViewBuilderFactoryInterface;
use Sulu\Component\Security\Authorization\PermissionTypes;
use Sulu\Component\Security\Authorization\SecurityCheckerInterface;

class WebsiteSettingsColorsAdmin extends Admin
{
    // Clé du formulaire XML de la liste
    final public const LIST_KEY = 'website_settings_colors';

    // Clé du formulaire XML
    final public const FORM_KEY = 'website_settings_colors_details';

    final public const LIST_VIEW = 'otd_sudcms_config.website_settings.colors_list';

    final public const ADD_FORM_VIEW = 'otd_sudcms_config.website_settings.colors_add_form';

    final public const ADD_FORM_DETAILS_VIEW = 'otd_sudcms_config.website_settings.colors_add_form.details';

    final public const EDIT_FORM_VIEW = 'otd_sudcms_config.website_settings.colors_edit_form';

    final public const EDIT_FORM_DETAILS_VIEW = 'otd_sudcms_config.website_settings.colors_edit_form.details';

    public function __construct(
        private readonly ViewBuilderFactoryInterface $viewBuilderFactory,
        private readonly SecurityCheckerInterface $securityChecker,
        private readonly ReferenceViewBuilderFactoryInterface $referenceViewBuilderFactory,
    ) {
    }

    public function configureNavigationItems(NavigationItemCollection $navigationItemCollection): void
    {
    }

    public function configureViews(ViewCollection $viewCollection): void
    {
        if ($this->securityChecker->hasPermission(WebsiteSettingsAdmin::SECURITY_CONTEXT, PermissionTypes::EDIT)) {
            $listToolbarActions = [new ToolbarAction('sulu_admin.add'), new ToolbarAction('sulu_admin.delete')];

            // List view
            $listView = $this->viewBuilderFactory->createListViewBuilder(
                self::LIST_VIEW,
                '/website-settings/colors',
            )
                ->setResourceKey(WebsiteSettingsColors::RESOURCE_KEY)
                ->setListKey(self::LIST_KEY)
                ->setTitle('sudcms.website_settings.colors')
                ->addListAdapters(['table'])
                ->setAddView(static::ADD_FORM_VIEW)
                ->setEditView(static::EDIT_FORM_VIEW)
                ->addToolbarActions($listToolbarActions);
            $viewCollection->add($listView);

            // Add form view
            $addFormView = $this->viewBuilderFactory->createResourceTabViewBuilder(
                self::ADD_FORM_VIEW,
                '/website-settings/colors/add',
            )
                ->setResourceKey(WebsiteSettingsColors::RESOURCE_KEY)
                ->setBackView(static::LIST_VIEW);

            $viewCollection->add($addFormView);

            // Add details form view
            $addDetailsFormView = $this->viewBuilderFactory->createFormViewBuilder(
                self::ADD_FORM_DETAILS_VIEW,
                '/details',
            )
                ->setResourceKey(WebsiteSettingsColors::RESOURCE_KEY)
                ->setFormKey(self::FORM_KEY)
                ->setTabTitle('sulu_admin.details')
                ->setEditView(static::EDIT_FORM_VIEW)
                ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                ->setParent(static::ADD_FORM_VIEW);

            $viewCollection->add($addDetailsFormView);

            // Edit form view
            $editFormView = $this->viewBuilderFactory->createResourceTabViewBuilder(
                static::EDIT_FORM_VIEW,
                '/website-settings/colors/edit/:id',
            )
                ->setResourceKey(WebsiteSettingsColors::RESOURCE_KEY)
                ->setBackView(static::LIST_VIEW)
                ->setTitleProperty('title');

            $viewCollection->add($editFormView);

            $formToolbarActions = [
                new ToolbarAction('sulu_admin.save'),
                new ToolbarAction('sulu_admin.delete'),
            ];

            // Edit details form view
            $editDetailsFormView = $this->viewBuilderFactory->createFormViewBuilder(
                static::EDIT_FORM_DETAILS_VIEW,
                '/details',
            )
                ->setResourceKey(WebsiteSettingsColors::RESOURCE_KEY)
                ->setFormKey(self::FORM_KEY)
                ->setTabTitle('sulu_admin.details')
                ->addToolbarActions($formToolbarActions)
                ->setParent(static::EDIT_FORM_VIEW);

            $viewCollection->add($editDetailsFormView);

            $viewCollection->add(
                $this->viewBuilderFactory
                    ->createResourceTabViewBuilder(static::EDIT_FORM_VIEW . '.insights', '/insights')
                    ->setResourceKey(WebsiteSettingsColors::RESOURCE_KEY)
                    ->setTabOrder(6144)
                    ->setTabTitle('sulu_admin.insights')
                    ->setTitleProperty('')
                    ->setParent(static::EDIT_FORM_VIEW),
            );

            $viewCollection->add(
                $this->referenceViewBuilderFactory
                    ->createReferenceListViewBuilder(
                        static::EDIT_FORM_VIEW . '.insights.reference',
                        '/references',
                        WebsiteSettingsColors::RESOURCE_KEY,
                    )
                    ->setParent(static::EDIT_FORM_VIEW . '.insights'),
            );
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
