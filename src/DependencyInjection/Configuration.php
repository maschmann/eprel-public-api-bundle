<?php

declare(strict_types=1);

namespace Asm\EprelApiClientBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * @api
 */
final class Configuration implements ConfigurationInterface
{
    #[\Override]
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('asm_eprel_api_client');
        $rootNode = $treeBuilder->getRootNode();

        /** @psalm-suppress UnusedMethodCall */
        $rootNode
            ->children()
                ->scalarNode('api_key')
                    ->defaultNull()
                    ->info('The EPREL API key.')
                ->end()
                ->scalarNode('uri')
                    ->defaultValue('https://eprel.ec.europa.eu/api')
                    ->info('The base URI of the EPREL API.')
                ->end()
                ->scalarNode('assets_uri')
                    ->defaultValue(
                        'https://ec.europa.eu/assets/move-ener/eprel/EPREL%20Public/Nested-labels%20thumbnails/'
                    )
                    ->info('The assets URI for energy labels.')
                ->end()
                ->scalarNode('version')
                    ->defaultValue('latest')
                    ->info('The API version to use.')
                ->end()
                ->integerNode('cache_ttl')
                    ->defaultValue(3600)
                    ->info('The cache TTL in seconds.')
                ->end()
                ->scalarNode('cache_service')
                    ->defaultNull()
                    ->info('The ID of a Psr\Cache\CacheItemPoolInterface service.')
                ->end()
                ->scalarNode('logger_service')
                    ->defaultNull()
                    ->info('The ID of a Psr\Log\LoggerInterface service.')
                ->end()
                ->scalarNode('http_client_service')
                    ->defaultNull()
                    ->info('The ID of a GuzzleHttp\ClientInterface service.')
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
