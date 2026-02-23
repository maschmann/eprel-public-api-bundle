<?php

declare(strict_types=1);

namespace Asm\EprelApiClientBundle\Tests\DependencyInjection;

use Asm\EprelApiClientBundle\DependencyInjection\AsmEprelApiClientExtension;
use Asm\EprelApiClient\EprelClient;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

class AsmEprelApiClientExtensionTest extends TestCase
{
    public function testGetConfiguration(): void
    {
        $extension = new AsmEprelApiClientExtension();
        $this->assertNotNull(
            $extension->getConfiguration([], new ContainerBuilder())
        );
    }

    public function testLoadDefaultConfiguration(): void
    {
        $container = new ContainerBuilder();
        $extension = new AsmEprelApiClientExtension();
        $extension->load([], $container);

        $this->assertTrue($container->hasDefinition('asm_eprel_api_client.client'));

        $definition = $container->getDefinition('asm_eprel_api_client.client');
        $this->assertSame(EprelClient::class, $definition->getClass());

        $args = $definition->getArgument('$params');
        $this->assertIsArray($args);
        $this->assertNull($args['apiKey']);
        $this->assertSame('https://eprel.ec.europa.eu/api', $args['uri']);
        $this->assertSame(
            'https://ec.europa.eu/assets/move-ener/eprel/EPREL%20Public/Nested-labels%20thumbnails/',
            $args['assetsUri']
        );
        $this->assertSame('latest', $args['version']);
        $this->assertSame(3600, $args['cacheTtl']);
        $this->assertArrayNotHasKey('cache', $args);
        $this->assertArrayNotHasKey('logger', $args);
        $this->assertArrayNotHasKey('httpClient', $args);
    }

    public function testLoadWithCustomConfiguration(): void
    {
        $container = new ContainerBuilder();
        $extension = new AsmEprelApiClientExtension();
        $extension->load([
            'asm_eprel_api_client' => [
                'api_key' => 'test_key',
                'uri' => 'https://example.com/api',
                'assets_uri' => 'https://example.com/assets/',
                'version' => 'v2',
                'cache_ttl' => 7200,
                'cache_service' => 'my_cache',
                'logger_service' => 'my_logger',
                'http_client_service' => 'my_http_client',
            ]
        ], $container);

        $definition = $container->getDefinition('asm_eprel_api_client.client');
        $args = $definition->getArgument('$params');

        $this->assertIsArray($args);
        $this->assertSame('test_key', $args['apiKey']);
        $this->assertSame('https://example.com/api', $args['uri']);
        $this->assertSame('https://example.com/assets/', $args['assetsUri']);
        $this->assertSame('v2', $args['version']);
        $this->assertSame(7200, $args['cacheTtl']);

        $this->assertInstanceOf(Reference::class, $args['cache']);
        $this->assertSame('my_cache', (string) $args['cache']);

        $this->assertInstanceOf(Reference::class, $args['logger']);
        $this->assertSame('my_logger', (string) $args['logger']);

        $this->assertInstanceOf(Reference::class, $args['httpClient']);
        $this->assertSame('my_http_client', (string) $args['httpClient']);
    }
}
