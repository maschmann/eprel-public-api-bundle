<?php

declare(strict_types=1);

namespace Asm\EprelApiClientBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\DependencyInjection\Reference;

class AsmEprelApiClientExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new PhpFileLoader($container, new FileLocator(__DIR__.'/../../config'));
        $loader->load('services.php');

        $definition = $container->getDefinition('asm_eprel_api_client.client');

        $clientArgs = [
            'apiKey' => $config['api_key'],
            'uri' => $config['uri'],
            'assetsUri' => $config['assets_uri'],
            'version' => $config['version'],
            'cacheTtl' => $config['cache_ttl'],
        ];

        if (null !== $config['cache_service']) {
            $clientArgs['cache'] = new Reference($config['cache_service']);
        }

        if (null !== $config['logger_service']) {
            $clientArgs['logger'] = new Reference($config['logger_service']);
        }

        if (null !== $config['http_client_service']) {
            $clientArgs['httpClient'] = new Reference($config['http_client_service']);
        }

        $definition->setArgument('$params', $clientArgs);
    }
}
