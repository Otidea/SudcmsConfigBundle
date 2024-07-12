<?php

namespace Otd\SudcmsConfigBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder()
    {
        $treeBuilder = new TreeBuilder('website_settings_blocks_styles');
        $rootNode = $treeBuilder->getRootNode();

        // You can add configuration options here if needed

        return $treeBuilder;
    }
}
