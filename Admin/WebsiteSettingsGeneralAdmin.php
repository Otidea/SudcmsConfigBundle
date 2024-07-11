<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Admin\WebsiteSettings;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsGeneral;
use Sulu\Bundle\AdminBundle\Admin\Admin;
use Sulu\Bundle\AdminBundle\Admin\Navigation\NavigationItemCollection;
use Sulu\Bundle\AdminBundle\Admin\View\ToolbarAction;
use Sulu\Bundle\AdminBundle\Admin\View\ViewBuilderFactoryInterface;
use Sulu\Bundle\AdminBundle\Admin\View\ViewCollection;
use Sulu\Component\Security\Authorization\PermissionTypes;
use Sulu\Component\Security\Authorization\SecurityCheckerInterface;

class WebsiteSettingsGeneralAdmin extends Admin
{
    public const TAB_VIEW_GENERAL = 'app.website_settings.general';
    public const FORM_VIEW_GENERAL = 'app.website_settings.general.form';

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
        if ($this->securityChecker->hasPermission(WebsiteSettingsGeneral::SECURITY_CONTEXT, PermissionTypes::EDIT)) {
            $viewCollection->add(
                $this->viewBuilderFactory->createResourceTabViewBuilder(
                    static::TAB_VIEW_GENERAL,
                    '/website-settings/general/:id',
                )
                    ->setResourceKey(WebsiteSettingsGeneral::RESOURCE_KEY)
                    ->setAttributeDefault('id', '-'),
            );

            $viewCollection->add(
                $this->viewBuilderFactory->createFormViewBuilder(static::FORM_VIEW_GENERAL, '/details')
                    ->setResourceKey(WebsiteSettingsGeneral::RESOURCE_KEY)
                    ->setFormKey(WebsiteSettingsGeneral::FORM_KEY)
                    ->setTabTitle('sulu_admin.details')
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setParent(static::TAB_VIEW_GENERAL),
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
