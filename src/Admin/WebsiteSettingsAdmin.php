<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Admin;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsMenu;
use Sulu\Bundle\AdminBundle\Admin\Admin;
use Sulu\Bundle\AdminBundle\Admin\Navigation\NavigationItem;
use Sulu\Bundle\AdminBundle\Admin\Navigation\NavigationItemCollection;
use Sulu\Bundle\AdminBundle\Admin\View\ViewCollection;
use Sulu\Component\Security\Authorization\PermissionTypes;
use Sulu\Component\Security\Authorization\SecurityCheckerInterface;

class WebsiteSettingsAdmin extends Admin
{
    public const SECURITY_CONTEXT_PARENT = 'sudcms.website_settings.website';
    public const SECURITY_CONTEXT = 'sudcms.website_settings.';

    public function __construct(
        private readonly SecurityCheckerInterface $securityChecker,
    ) {
    }

    public function configureNavigationItems(NavigationItemCollection $navigationItemCollection): void
    {
        if ($this->securityChecker->hasPermission(self::SECURITY_CONTEXT, PermissionTypes::EDIT)) {
            $rootNavigationItem = new NavigationItem('sudcms.website_settings.');
            $rootNavigationItem->setIcon('fa-sliders');
            $rootNavigationItem->setPosition(200);

            $navigationItemGeneral = new NavigationItem('sudcms.website_settings.general');
            $navigationItemGeneral->setView(WebsiteSettingsGeneralAdmin::TAB_VIEW_GENERAL);

            $navigationItemMenu = new NavigationItem('sudcms.website_settings.menu');
            $navigationItemMenu->setView(WebsiteSettingsMenuAdmin::TAB_VIEW_MENU);

            $navigationItemColors = new NavigationItem('sudcms.website_settings.website_colors');
            $navigationItemColors->setView(WebsiteSettingsColorsAdmin::LIST_VIEW);

            $navigationItemFonts = new NavigationItem('sudcms.website_settings.fonts.');
            $navigationItemFonts->setView(WebsiteSettingsFontsAdmin::LIST_VIEW);

            $navigationItemBlocks = new NavigationItem('sudcms.website_settings.blocks');
            $navigationItemBlocks->setView(WebsiteSettingsBlocksAdmin::TAB_VIEW_BLOCKS);

            $navigationItemBlocksColors = new NavigationItem('sudcms.website_settings.blocks_colors');
            $navigationItemBlocksColors->setView(WebsiteSettingsBlocksColorsAdmin::LIST_VIEW);

            $navigationItemBlocksStyles = new NavigationItem('sudcms.website_settings.blocks_styles');
            $navigationItemBlocksStyles->setView(WebsiteSettingsBlocksStylesAdmin::LIST_VIEW);

            $navigationItemButtonsStyles = new NavigationItem('sudcms.website_settings.buttons_styles');
            $navigationItemButtonsStyles->setView(WebsiteSettingsButtonsStylesAdmin::LIST_VIEW);

            $rootNavigationItem->addChild($navigationItemGeneral);
            $rootNavigationItem->addChild($navigationItemMenu);
            $rootNavigationItem->addChild($navigationItemColors);
            $rootNavigationItem->addChild($navigationItemFonts);
            $rootNavigationItem->addChild($navigationItemBlocks);
            $rootNavigationItem->addChild($navigationItemBlocksColors);
            $rootNavigationItem->addChild($navigationItemBlocksStyles);
            $rootNavigationItem->addChild($navigationItemButtonsStyles);

            $navigationItemCollection->add($rootNavigationItem);
        }
    }

    public function configureViews(ViewCollection $viewCollection): void
    {
    }

    /**
     * @return mixed[]
     */
    public function getSecurityContexts(): array
    {
        return [
            self::SULU_ADMIN_SECURITY_SYSTEM => [
                self::SECURITY_CONTEXT_PARENT => [
                    self::SECURITY_CONTEXT => [
                        PermissionTypes::VIEW,
                        PermissionTypes::ADD,
                        PermissionTypes::EDIT,
                        PermissionTypes::DELETE,
                    ],
                ],
            ],
        ];
    }
}
