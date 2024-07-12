<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Admin;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsBlocksStyles;
use Sulu\Bundle\ActivityBundle\Infrastructure\Sulu\Admin\View\ActivityViewBuilderFactoryInterface;
use Sulu\Bundle\AdminBundle\Admin\Admin;
use Sulu\Bundle\AdminBundle\Admin\Navigation\NavigationItemCollection;
use Sulu\Bundle\AdminBundle\Admin\View\ToolbarAction;
use Sulu\Bundle\AdminBundle\Admin\View\ViewBuilderFactoryInterface;
use Sulu\Bundle\AdminBundle\Admin\View\ViewCollection;
use Sulu\Bundle\ReferenceBundle\Infrastructure\Sulu\Admin\View\ReferenceViewBuilderFactoryInterface;
use Sulu\Component\Security\Authorization\PermissionTypes;
use Sulu\Component\Security\Authorization\SecurityCheckerInterface;

class WebsiteSettingsBlocksColorsAdmin extends Admin
{
    // Clé du formulaire XML
    final public const LIST_KEY = 'website_settings_blocks_colors';

    // Clé du formulaire XML
    final public const FORM_KEY = 'website_settings_blocks_colors_details';

    final public const LIST_VIEW = 'otd_sudcms_config.website_settings.blocks_colors_list';

    final public const ADD_FORM_VIEW = 'otd_sudcms_config.website_settings.blocks_colors_add_form';

    final public const EDIT_FORM_VIEW = 'otd_sudcms_config.website_settings.blocks_colors_edit_form';

    public function __construct(
        private readonly ViewBuilderFactoryInterface $viewBuilderFactory,
        private readonly SecurityCheckerInterface $securityChecker,
        private readonly ActivityViewBuilderFactoryInterface $activityViewBuilderFactory,
        private readonly ReferenceViewBuilderFactoryInterface $referenceViewBuilderFactory,
    ) {
    }

    public function configureNavigationItems(NavigationItemCollection $navigationItemCollection): void
    {
    }

    public function configureViews(ViewCollection $viewCollection): void
    {
        if ($this->securityChecker->hasPermission(WebsiteSettingsBlocksColors::SECURITY_CONTEXT, PermissionTypes::EDIT)) {
            $listToolbarActions = [new ToolbarAction('sulu_admin.add'), new ToolbarAction('sulu_admin.delete')];
            $listView = $this->viewBuilderFactory->createListViewBuilder(
                self::LIST_VIEW,
                '/website-settings/blocks-colors',
            )
                ->setResourceKey(WebsiteSettingsBlocksColors::RESOURCE_KEY)
                ->setListKey(self::LIST_KEY)
                ->setTitle('sudcms.website_settings.blocks_colors')
                ->addListAdapters(['table'])
                ->setAddView(static::ADD_FORM_VIEW)
                ->setEditView(static::EDIT_FORM_VIEW)
                ->addToolbarActions($listToolbarActions);
            $viewCollection->add($listView);

            $addFormView = $this->viewBuilderFactory->createResourceTabViewBuilder(
                self::ADD_FORM_VIEW,
                '/website-settings/blocks-colors/add',
            )
                ->setResourceKey(WebsiteSettingsBlocksColors::RESOURCE_KEY)
                ->setBackView(static::LIST_VIEW);
            $viewCollection->add($addFormView);

            $addDetailsFormView = $this->viewBuilderFactory->createFormViewBuilder(
                self::ADD_FORM_VIEW . '.details',
                '/details',
            )
                ->setResourceKey(WebsiteSettingsBlocksColors::RESOURCE_KEY)
                ->setFormKey(self::FORM_KEY)
                ->setTabTitle('sulu_admin.details')
                ->setEditView(static::EDIT_FORM_VIEW)
                ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                ->setParent(static::ADD_FORM_VIEW);
            $viewCollection->add($addDetailsFormView);

            $editFormView = $this->viewBuilderFactory->createResourceTabViewBuilder(
                static::EDIT_FORM_VIEW,
                '/website-settings/blocks-colors/:id',
            )
                ->setResourceKey(WebsiteSettingsBlocksColors::RESOURCE_KEY)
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
                ->setResourceKey(WebsiteSettingsBlocksColors::RESOURCE_KEY)
                ->setFormKey(self::FORM_KEY)
                ->setTabTitle('sulu_admin.details')
                ->addToolbarActions($formToolbarActions)
                ->setParent(static::EDIT_FORM_VIEW);
            $viewCollection->add($editDetailsFormView);

            $viewCollection->add(
                $this->viewBuilderFactory
                    ->createResourceTabViewBuilder(static::EDIT_FORM_VIEW . '.insights', '/insights')
                    ->setResourceKey(WebsiteSettingsBlocksColors::RESOURCE_KEY)
                    ->setTabOrder(6144)
                    ->setTabTitle('sulu_admin.insights')
                    ->setTitleProperty('')
                    ->setParent(static::EDIT_FORM_VIEW),
            );

            $viewCollection->add(
                $this->activityViewBuilderFactory
                    ->createActivityListViewBuilder(
                        static::EDIT_FORM_VIEW . '.insights.activity',
                        '/activities',
                        WebsiteSettingsBlocksColors::RESOURCE_KEY,
                    )
                    ->setParent(static::EDIT_FORM_VIEW . '.insights'),
            );

            $viewCollection->add(
                $this->referenceViewBuilderFactory
                    ->createReferenceListViewBuilder(
                        static::EDIT_FORM_VIEW . '.insights.reference',
                        '/references',
                        WebsiteSettingsBlocksColors::RESOURCE_KEY,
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
