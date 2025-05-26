<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Admin;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneral;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralCard;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralForm;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralPagination;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralPopup;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralSearchSystem;
use Sulu\Bundle\AdminBundle\Admin\Admin;
use Sulu\Bundle\AdminBundle\Admin\Navigation\NavigationItemCollection;
use Sulu\Bundle\AdminBundle\Admin\View\ToolbarAction;
use Sulu\Bundle\AdminBundle\Admin\View\ViewBuilderFactoryInterface;
use Sulu\Bundle\AdminBundle\Admin\View\ViewCollection;
use Sulu\Component\Security\Authorization\PermissionTypes;
use Sulu\Component\Security\Authorization\SecurityCheckerInterface;

class WebsiteSettingsGeneralAdmin extends Admin
{
    public const TAB_VIEW_GENERAL = 'otd_sudcms_config.website_settings.general';
    public const FORM_VIEW_GENERAL = 'otd_sudcms_config.website_settings.general.form';
    public const FORM_VIEW_CARD = 'otd_sudcms_config.website_settings.general.card_form';
    public const FORM_VIEW_FORM = 'otd_sudcms_config.website_settings.general.form_form';
    public const FORM_VIEW_PAGINATION = 'otd_sudcms_config.website_settings.general.pagination_form';
    public const FORM_VIEW_POPUP = 'otd_sudcms_config.website_settings.general.popup_form';
    public const FORM_VIEW_SEARCH_SYSTEM = 'otd_sudcms_config.website_settings.general.search_system_form';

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
                    ->setTabOrder(1)
                    ->setParent(static::TAB_VIEW_GENERAL),
            );

            $generalFormView = $viewCollection->get(static::FORM_VIEW_GENERAL)->getView();

            $viewCollection->add(
                $this->viewBuilderFactory->createFormViewBuilder(static::FORM_VIEW_CARD, '/card')
                    ->setResourceKey(WebsiteSettingsGeneralCard::RESOURCE_KEY)
                    ->setFormKey(WebsiteSettingsGeneralCard::FORM_KEY)
                    ->setTabTitle('sudcms.website_default_card_menu')
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setTabOrder($generalFormView->getOption('tabOrder') + 1)
                    ->setParent(static::TAB_VIEW_GENERAL),
            );

            $viewCollection->add(
                $this->viewBuilderFactory->createFormViewBuilder(static::FORM_VIEW_FORM, '/form')
                    ->setResourceKey(WebsiteSettingsGeneralForm::RESOURCE_KEY)
                    ->setFormKey(WebsiteSettingsGeneralForm::FORM_KEY)
                    ->setTabTitle('sudcms.website_default_form_menu')
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setTabOrder($generalFormView->getOption('tabOrder') + 1)
                    ->setParent(static::TAB_VIEW_GENERAL),
            );

            $viewCollection->add(
                $this->viewBuilderFactory->createFormViewBuilder(static::FORM_VIEW_PAGINATION, '/pagination')
                    ->setResourceKey(WebsiteSettingsGeneralPagination::RESOURCE_KEY)
                    ->setFormKey(WebsiteSettingsGeneralPagination::FORM_KEY)
                    ->setTabTitle('sudcms.website_default_pagination_menu')
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setTabOrder($generalFormView->getOption('tabOrder') + 1)
                    ->setParent(static::TAB_VIEW_GENERAL),
            );

            $viewCollection->add(
                $this->viewBuilderFactory->createFormViewBuilder(static::FORM_VIEW_POPUP, '/popup')
                    ->setResourceKey(WebsiteSettingsGeneralPopup::RESOURCE_KEY)
                    ->setFormKey(WebsiteSettingsGeneralPopup::FORM_KEY)
                    ->setTabTitle('sudcms.website_default_popup_menu')
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setTabOrder($generalFormView->getOption('tabOrder') + 1)
                    ->setParent(static::TAB_VIEW_GENERAL),
            );

            $viewCollection->add(
                $this->viewBuilderFactory->createFormViewBuilder(static::FORM_VIEW_SEARCH_SYSTEM, '/search-system')
                    ->setResourceKey(WebsiteSettingsGeneralSearchSystem::RESOURCE_KEY)
                    ->setFormKey(WebsiteSettingsGeneralSearchSystem::FORM_KEY)
                    ->setTabTitle('sudcms.website_default_search_menu')
                    ->addToolbarActions([new ToolbarAction('sulu_admin.save')])
                    ->setTabOrder($generalFormView->getOption('tabOrder') + 1)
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
