<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\DependencyInjection;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksStyles;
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
     * Allow an extension to prepend the extension configurations.
     */
    public function prepend(ContainerBuilder $container): void
    {
        if ($container->hasExtension('sulu_route')) {
            $container->prependExtensionConfig(
                'sulu_route',
                [
                    'mappings' => [
                        WebsiteSettingsBlocksStyles::class => [
                            'generator' => 'schema',
                            'options' => ['route_schema' => '/events/{object.getId()}'],
                            'resource_key' => WebsiteSettingsBlocksStyles::RESOURCE_KEY,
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
                    'resources' => [
                        'website_settings_blocks_styles' => [
                            'routes' => [
                                'list' => 'otd_sducms.get_website_settings_blocks_styles',
                                'detail' => 'otd_sducms.get_website_settings_blocks_styles',
                            ],
                        ],
                    ],
                ],
            );
        }

        $container->loadFromExtension('framework', [
            'default_locale' => 'fr',
            'translator' => ['paths' => [__DIR__ . '/../Resources/config/translations']],
            // ...
        ]);
    }

    public function load(array $configs, ContainerBuilder $container)
    {
        $loader = new XmlFileLoader(
            $container,
            new FileLocator(__DIR__ . '/../Resources/config'),
        );

        $loader->load('services.xml');
    }
}
