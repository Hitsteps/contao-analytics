<?php

namespace Hitsteps\ContaoAnalytics;

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * Configuration (config/config.yaml of the website):
 *
 *     hitsteps:
 *         code: 'YOUR_SITE_CODE'   # or the HITSTEPS_CODE environment variable
 *         enabled: true
 */
class HitstepsAnalyticsBundle extends AbstractBundle
{
    public const VERSION = '1.0.0';

    protected string $extensionAlias = 'hitsteps';

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->scalarNode('code')
                    ->info('Tracking code of the website: the site code or the whole snippet from the Hitsteps dashboard. Empty: the HITSTEPS_CODE environment variable.')
                    ->defaultValue('')
                ->end()
                ->booleanNode('enabled')
                    ->info('Set to false to pause tracking.')
                    ->defaultTrue()
                ->end()
            ->end()
        ;
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->parameters()
            ->set('hitsteps.code', $config['code'])
            ->set('hitsteps.enabled', $config['enabled'])
        ;

        $container->import('../config/services.yaml');
    }
}
