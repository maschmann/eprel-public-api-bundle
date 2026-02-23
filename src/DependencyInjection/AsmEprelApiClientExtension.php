<?php

declare(strict_types=1);

namespace Asm\EprelApiClientBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Reference;

/**
 * @api
 */
final class AsmEprelApiClientExtension extends Extension
{
    #[\Override]
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new PhpFileLoader($container, new FileLocator(__DIR__ . '/../../config'));
        $loader->load('services.php');

        $definition = $container->getDefinition('asm_eprel_api_client.client');

        $clientArgs = [
            'apiKey' => $config['api_key'] ?? null,
            'uri' => $config['uri'] ?? null,
            'assetsUri' => $config['assets_uri'] ?? null,
            'version' => $config['version'] ?? null,
        ];

        $clientArgs['cacheTtl'] = isset($config['cache_ttl']) ? (int) $config['cache_ttl'] : 3600;

        if (isset($config['cache_service'])) {
            $clientArgs['cache'] = new Reference((string) $config['cache_service']);
        }

        if (isset($config['logger_service'])) {
            $clientArgs['logger'] = new Reference((string) $config['logger_service']);
        }

        if (isset($config['http_client_service'])) {
            $clientArgs['httpClient'] = new Reference((string) $config['http_client_service']);
        }

        $definition->setArgument('$params', $clientArgs);
    }
}
