<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Admin;

use Otd\SudcmsConfigBundle\Admin\WebsiteSettings\WebsiteSettingsBlocksAdmin;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettings\WebsiteSettingsBlocksColorsAdmin;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettings\WebsiteSettingsBlocksStylesAdmin;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettings\WebsiteSettingsColorsAdmin;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettings\WebsiteSettingsFontsAdmin;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettings\WebsiteSettingsGeneralAdmin;
use Otd\SudcmsConfigBundle\Admin\WebsiteSettings\WebsiteSettingsMenuAdmin;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettings\WebsiteSettingsMenu;
use Sulu\Bundle\AdminBundle\Admin\Admin;
use Sulu\Bundle\AdminBundle\Admin\Navigation\NavigationItem;
use Sulu\Bundle\AdminBundle\Admin\Navigation\NavigationItemCollection;
use Sulu\Bundle\AdminBundle\Admin\View\ViewCollection;
use Sulu\Component\Security\Authorization\PermissionTypes;
use Sulu\Component\Security\Authorization\SecurityCheckerInterface;

class WebsiteSettingsAdmin extends Admin
{
    public function __construct(
        private readonly SecurityCheckerInterface $securityChecker,
    ) {
    }

    public function configureNavigationItems(NavigationItemCollection $navigationItemCollection): void
    {
        if ($this->securityChecker->hasPermission(WebsiteSettingsMenu::SECURITY_CONTEXT, PermissionTypes::EDIT)) {
            $rootNavigationItem = new NavigationItem('sudcms.website_settings.');
            $rootNavigationItem->setIcon('fa-sliders');
            $rootNavigationItem->setPosition(200);

            $navigationItemGeneral = new NavigationItem('sudcms.website_settings.general');
            $navigationItemGeneral->setView(WebsiteSettingsGeneralAdmin::TAB_VIEW_GENERAL);

            $navigationItemColors = new NavigationItem('sudcms.website_settings.website_colors');
            $navigationItemColors->setView(WebsiteSettingsColorsAdmin::COLORS_LIST_VIEW);

            $navigationItemFonts = new NavigationItem('sudcms.website_settings.fonts.');
            $navigationItemFonts->setView(WebsiteSettingsFontsAdmin::LIST_VIEW);

            $navigationItemMenu = new NavigationItem('sudcms.website_settings.menu');
            $navigationItemMenu->setView(WebsiteSettingsMenuAdmin::TAB_VIEW_MENU);

            $navigationItemBlocks = new NavigationItem('sudcms.website_settings.blocks');
            $navigationItemBlocks->setView(WebsiteSettingsBlocksAdmin::TAB_VIEW_BLOCKS);

            $navigationItemBlocksColors = new NavigationItem('sudcms.website_settings.blocks_colors');
            $navigationItemBlocksColors->setView(WebsiteSettingsBlocksColorsAdmin::LIST_VIEW);

            $navigationItemBlocksStyles = new NavigationItem('sudcms.website_settings.blocks_styles');
            $navigationItemBlocksStyles->setView(WebsiteSettingsBlocksStylesAdmin::LIST_VIEW);

            $rootNavigationItem->addChild($navigationItemGeneral);
            $rootNavigationItem->addChild($navigationItemColors);
            $rootNavigationItem->addChild($navigationItemFonts);
            $rootNavigationItem->addChild($navigationItemMenu);
            $rootNavigationItem->addChild($navigationItemBlocks);
            $rootNavigationItem->addChild($navigationItemBlocksColors);
            $rootNavigationItem->addChild($navigationItemBlocksStyles);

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
                'app.website_settings' => [
                    WebsiteSettingsMenu::SECURITY_CONTEXT => [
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
