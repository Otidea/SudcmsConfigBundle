<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle;

use Otd\SudcmsConfigBundle\Entity\Account;
use Otd\SudcmsConfigBundle\Entity\Contact;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocks;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksStyles;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsButtonsStyles;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFonts;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFontsProperties;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneral;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralCard;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralForm;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralPagination;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralPopup;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneralSearchSystem;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsMenu;
use Sulu\Bundle\FormBundle\SuluFormBundle;
use Sulu\Bundle\MediaBundle\Media\FormatLoader\XmlFormatLoader10;
use Sulu\Bundle\MediaBundle\Media\FormatLoader\XmlFormatLoader11;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\Config\Loader\DelegatingLoader;
use Symfony\Component\Config\Loader\LoaderResolver;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

class OtdSudcmsConfigBundle extends AbstractBundle
{
    public function loadExtension(
        array $config,
        ContainerConfigurator $container,
        ContainerBuilder $builder,
    ): void {
        // Charger le fichier image-formats.xml du bundle
        $filePath = __DIR__ . '/../config/image-formats.xml';

        if (\file_exists($filePath)) {
            $folder = \dirname($filePath);
            $file = \basename($filePath);

            $locator = new FileLocator($folder);
            $xmlLoader10 = new XmlFormatLoader10($locator);
            $xmlLoader11 = new XmlFormatLoader11($locator);

            // Crée un résolveur pour gérer les versions XML
            $resolver = new LoaderResolver([$xmlLoader10, $xmlLoader11]);
            $loader = new DelegatingLoader($resolver);

            // Charge les formats à partir du fichier XML
            $newFormats = $loader->load($file);

            // Récupère les formats existants de Sulu
            $existingFormats = $builder->hasParameter('sulu_media.image.formats')
                ? $builder->getParameter('sulu_media.image.formats')
                : [];

            // Vérification des doublons
            foreach ($newFormats as $newFormat) {
                $newFormatKey = $newFormat['key'];

                // Si la clé du nouveau format existe déjà dans les formats existants
                if (\array_key_exists($newFormatKey, $existingFormats)) {
                    throw new \InvalidArgumentException(
                        \sprintf(
                            'Le format média avec la clé "%s" existe déjà dans la configuration Sulu.',
                            $newFormatKey,
                        )
                    );
                }
            }

            // Fusionne les formats existants avec les nouveaux formats
            $mergedFormats = \array_merge($existingFormats, $newFormats);

            // Met à jour le paramètre avec les formats fusionnés
            $builder->setParameter('sulu_media.image.formats', $mergedFormats);
        }
        $container->import('../config/services.yaml');

        if (!class_exists(SuluFormBundle::class)) {
            $container->import('../config/services/null_form_content_type.yaml');
        }
    }

    public function prependExtension(
        ContainerConfigurator $container,
        ContainerBuilder $builder,
    ): void {
        if ($builder->hasExtension('sulu_admin')) {
            $builder->prependExtensionConfig(
                'sulu_admin',
                [
                    'lists' => [
                        'directories' => [
                            __DIR__ . '/../config/lists',
                        ],
                    ],
                    'forms' => [
                        'directories' => [
                            __DIR__ . '/../config/forms',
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
                                        'empty_text' => 'sudcms.website_settings.color.no_selection',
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
                                        'empty_text' => 'sudcms.website_settings.fonts.no_selection',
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
                                        'empty_text' => 'sudcms.website_settings.block_color.no_selection',
                                        'overlay_title' => 'sudcms.website_settings.block_color.selection',
                                    ],
                                    'single_select' => [
                                        'display_property' => 'backgroundColor',
                                        'id_property' => 'id',
                                        'overlay_title' => 'sudcms.website_settings.block_color.selection',
                                    ],
                                ],
                            ],
                            'single_blocks_styles_selection' => [
                                'default_type' => 'list_overlay',
                                'resource_key' => WebsiteSettingsBlocksStyles::RESOURCE_KEY,
                                'types' => [
                                    'list_overlay' => [
                                        'adapter' => 'image_card_adapter',
                                        'list_key' => WebsiteSettingsBlocksStyles::RESOURCE_KEY . '_select',
                                        'display_properties' => ['twigFile'],
                                        'icon' => 'su-brush',
                                        'empty_text' => 'sudcms.website_settings.block_style.no_selection',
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
                        WebsiteSettingsButtonsStyles::RESOURCE_KEY => [
                            'routes' => [
                                'list' => 'otd_sudcms_config.cget_' . WebsiteSettingsButtonsStyles::ROUTE_KEY,
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsButtonsStyles::ROUTE_KEY,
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
                        WebsiteSettingsGeneralCard::RESOURCE_KEY => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsGeneralCard::ROUTE_KEY,
                            ],
                        ],
                        WebsiteSettingsGeneralForm::RESOURCE_KEY => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsGeneralForm::ROUTE_KEY,
                            ],
                        ],
                        WebsiteSettingsGeneralPagination::RESOURCE_KEY => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsGeneralPagination::ROUTE_KEY,
                            ],
                        ],
                        WebsiteSettingsGeneralPopup::RESOURCE_KEY => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsGeneralPopup::ROUTE_KEY,
                            ],
                        ],
                        WebsiteSettingsGeneralSearchSystem::RESOURCE_KEY => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . WebsiteSettingsGeneralSearchSystem::ROUTE_KEY,
                            ],
                        ],
                        Contact::RESOURCE_KEY_SEO => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . Contact::ROUTE_KEY_SEO,
                            ],
                        ],
                        Contact::RESOURCE_KEY_EXCERPT => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . Contact::ROUTE_KEY_EXCERPT,
                            ],
                        ],
                        Contact::RESOURCE_KEY_CONTENT => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . Contact::ROUTE_KEY_CONTENT,
                            ],
                        ],
                        Account::ROUTE_KEY_SEO => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . Account::ROUTE_KEY_SEO,
                            ]
                        ],
                        Account::RESOURCE_KEY_EXCERPT => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . Account::ROUTE_KEY_EXCERPT,
                            ],
                        ],
                        Account::RESOURCE_KEY_CONTENT => [
                            'routes' => [
                                'detail' => 'otd_sudcms_config.get_' . Account::ROUTE_KEY_CONTENT,
                            ],
                        ],
                    ],
                ],
            );
        }

        $builder->prependExtensionConfig(
            'sulu_core',
            [
                'content' => [
                    'structure' => [
                        'paths' => [
                            'page_site' => [
                                'path' => __DIR__ . '/../config/templates/pages',
                                'type' => 'page',
                            ],
                            'snippets' => [
                                'path' => __DIR__ . '/../config/templates/snippets',
                                'type' => 'snippet',
                            ],
                        ],
                    ],
                ],
            ],
        );

        $builder->prependExtensionConfig(
            'sulu_contact',
            [
                'objects' => [
                    'contact' => [
                        'model' => Contact::class,
                    ],
                    'account' => [
                        'model' => Account::class,
                    ]
                ]
            ]
        );

        $builder->prependExtensionConfig(
            'sulu_route',
            [
                'mappings' => [
                    Contact::class => [
                        'resource_key' => Contact::RESOURCE_KEY_CONTENT,
                    ],
                    Account::class => [
                        'resource_key' => Account::RESOURCE_KEY_CONTENT,
                    ]
                ],
            ]
        );

        $builder->prependExtensionConfig(
            'misd_phone_number',
            [
                'validator' => [
                    'default_region' => 'FR',
                ],
                'serializer' => [
                    'default_region' => 'FR',
                ],
            ]
        );
    }
}
