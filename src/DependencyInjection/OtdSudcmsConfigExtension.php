<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\DependencyInjection;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocks;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksStyles;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFonts;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFontsProperties;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneral;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsMenu;
use Sulu\Bundle\PersistenceBundle\DependencyInjection\PersistenceExtensionTrait;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\XmlFileLoader;

class OtdSudcmsConfigExtension extends Extension implements PrependExtensionInterface
{
    use PersistenceExtensionTrait;

    /**
     * @throws \Exception
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $loaderXml = new XmlFileLoader(
            $container,
            new FileLocator(__DIR__ . '/../Resources/config'),
        );

        $loaderXml->load('services.xml');
    }

    public function prepend(ContainerBuilder $container): void
    {
        if ($container->hasExtension('sulu_route')) {
            $container->prependExtensionConfig(
                'sulu_route',
                [
                    'mappings' => [
                        WebsiteSettingsMenu::class => [
                            'generator' => 'schema',
                            'options' => ['route_schema' => '/website_settings/menu/{object.getId()}'],
                            'resource_key' => WebsiteSettingsMenu::RESOURCE_KEY,
                        ],
                        WebsiteSettingsColors::class => [
                            'generator' => 'schema',
                            'options' => ['route_schema' => '/website_setting/colors/{object.getId()}'],
                            'resource_key' => WebsiteSettingsColors::RESOURCE_KEY,
                        ],
                        WebsiteSettingsBlocksColors::class => [
                            'generator' => 'schema',
                            'options' => ['route_schema' => '/website_settings/blocks_colors/{object.getId()}'],
                            'resource_key' => WebsiteSettingsBlocksColors::RESOURCE_KEY,
                        ],
                        WebsiteSettingsBlocksStyles::class => [
                            'generator' => 'schema',
                            'options' => ['route_schema' => '/website_settings/blocks_styles/{object.getId()}'],
                            'resource_key' => WebsiteSettingsBlocksStyles::RESOURCE_KEY,
                        ],
                        WebsiteSettingsFonts::class => [
                            'generator' => 'schema',
                            'options' => ['route_schema' => '/website_settings/fonts/{object.getId()}'],
                            'resource_key' => WebsiteSettingsFonts::RESOURCE_KEY,
                        ],
                        WebsiteSettingsFontsProperties::class => [
                            'generator' => 'schema',
                            'options' => ['route_schema' => '/website_settings/fonts/{object.getId()}/properties/{object.getId()}'],
                            'resource_key' => WebsiteSettingsFontsProperties::RESOURCE_KEY,
                        ],
                        WebsiteSettingsBlocks::class => [
                            'generator' => 'schema',
                            'options' => ['route_schema' => '/website_settings/blocks/{object.getId()}'],
                            'resource_key' => WebsiteSettingsBlocks::RESOURCE_KEY,
                        ],
                        WebsiteSettingsGeneral::class => [
                            'generator' => 'schema',
                            'options' => ['route_schema' => '/website_settings/general/{object.getId()}'],
                            'resource_key' => WebsiteSettingsGeneral::RESOURCE_KEY,
                        ],
                    ],
                ],
            );
        }

        if ($container->hasExtension('sulu_admin')) {
            $container->prependExtensionConfig(
                'sulu_admin',
                [
                    'lists' => [
                        'directories' => [
                            __DIR__ . '/../Resources/config/lists',
                        ],
                    ],
                    'forms' => [
                        'directories' => [
                            __DIR__ . '/../Resources/config/forms',
                        ],
                    ],
                    'field_type_options' => [
                        'single_selection' => [
                            'single_color_selection' => [
                                'default_type' => 'list_overlay',
                                'resource_key' => WebsiteSettingsColors::RESOURCE_KEY,
                                'types' => [
                                    'list_overlay' => [
                                        'adapter' => 'table',
                                        'list_key' => WebsiteSettingsColors::RESOURCE_KEY,
                                        'display_properties' => ['hexadecimalColor'],
                                        'icon' => 'su-brush',
                                        'empty_text' => 'sudcms.website_settings.color.no_selections',
                                        'overlay_title' => 'sudcms.website_settings.color.selection',
                                    ],
                                ],
                            ],
                            'single_font_selection' => [
                                'default_type' => 'list_overlay',
                                'resource_key' => WebsiteSettingsFontsProperties::RESOURCE_KEY,
                                'types' => [
                                    'list_overlay' => [
                                        'adapter' => 'table',
                                        'list_key' => WebsiteSettingsFontsProperties::RESOURCE_KEY,
                                        'display_properties' => ['cssClass'],
                                        'icon' => 'su-pen',
                                        'empty_text' => 'sudcms.website_settings.fonts.no_selections',
                                        'overlay_title' => 'sudcms.website_settings.fonts.selection',
                                    ],
                                ],
                            ],
                            'single_blocks_colors_selection' => [
                                'default_type' => 'list_overlay',
                                'resource_key' => WebsiteSettingsBlocksColors::RESOURCE_KEY,
                                'types' => [
                                    'list_overlay' => [
                                        'adapter' => 'table',
                                        'list_key' => WebsiteSettingsBlocksColors::RESOURCE_KEY . '_select',
                                        'display_properties' => ['backgroundColor'],
                                        'icon' => 'su-brush',
                                        'empty_text' => 'sudcms.website_settings.block_color.no_selections',
                                        'overlay_title' => 'sudcms.website_settings.block_color.selection',
                                    ],
                                    'single_select' => [
                                        'display_property' => 'backgroundColor',
                                        'id_property' => 'id',
                                        'overlay_title' => 'sudcms.website_settings.block_colors.selection',
                                    ],
                                ],
                            ],
                            'single_blocks_styles_selection' => [
                                'default_type' => 'list_overlay',
                                'resource_key' => WebsiteSettingsBlocksStyles::RESOURCE_KEY,
                                'types' => [
                                    'list_overlay' => [
                                        'adapter' => 'table',
                                        'list_key' => WebsiteSettingsBlocksStyles::RESOURCE_KEY . '_select',
                                        'display_properties' => ['twigFile'],
                                        'icon' => 'su-brush',
                                        'empty_text' => 'sudcms.website_settings.block_style.no_selections',
                                        'overlay_title' => 'sudcms.website_settings.block_style.selection',
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'resources' => [
                        WebsiteSettingsMenu::RESOURCE_KEY => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsMenu::ROUTE_KEY,
                            ],
                        ],
                        WebsiteSettingsColors::RESOURCE_KEY => [
                            'routes' => [
                                'list' => 'otd_sudcms_config.cget_' . WebsiteSettingsColors::ROUTE_KEY,
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsColors::ROUTE_KEY,
                            ],
                        ],
                        WebsiteSettingsBlocksColors::RESOURCE_KEY => [
                            'routes' => [
                                'list' => 'otd_sudcms_config.cget_' . WebsiteSettingsBlocksColors::ROUTE_KEY,
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsBlocksColors::ROUTE_KEY,
                            ],
                        ],
                        WebsiteSettingsBlocksStyles::RESOURCE_KEY => [
                            'routes' => [
                                'list' => 'otd_sudcms_config.cget_' . WebsiteSettingsBlocksStyles::ROUTE_KEY,
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsBlocksStyles::ROUTE_KEY,
                            ],
                        ],
                        WebsiteSettingsFonts::RESOURCE_KEY => [
                            'routes' => [
                                'list' => 'otd_sudcms_config.cget_' . WebsiteSettingsFonts::ROUTE_KEY,
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsFonts::ROUTE_KEY,
                            ],
                        ],
                        WebsiteSettingsFontsProperties::RESOURCE_KEY => [
                            'routes' => [
                                'list' => 'otd_sudcms_config.cget_' . WebsiteSettingsFontsProperties::ROUTE_KEY,
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsFontsProperties::ROUTE_KEY,
                            ],
                        ],
                        WebsiteSettingsBlocks::RESOURCE_KEY => [
                            'routes' => [
                                'list' => 'otd_sudcms_config.cget_' . WebsiteSettingsBlocks::ROUTE_KEY,
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsBlocks::ROUTE_KEY,
                            ],
                        ],
                        WebsiteSettingsGeneral::RESOURCE_KEY => [
                            'routes' => [
                                'list' => 'otd_sudcms_config.cget_' . WebsiteSettingsGeneral::ROUTE_KEY,
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsGeneral::ROUTE_KEY,
                            ],
                        ],
                    ],
                ],
            );
        }

        $container->prependExtensionConfig(
            'sulu_core',
            [
                'content' => [
                    'structure' => [
                        'paths' => [
                            'page_site' => [
                                'path' => __DIR__ . '/../Resources/config/templates/pages',
                                'type' => 'page',
                            ],
                        ],
                    ],
                ],
            ],
        );

        $container->loadFromExtension('framework', [
            'default_locale' => 'fr',
            'translator' => [
                'paths' => [
                    __DIR__ . '/../Resources/config/translations/',
                ],
            ],
        ]);
    }
}
