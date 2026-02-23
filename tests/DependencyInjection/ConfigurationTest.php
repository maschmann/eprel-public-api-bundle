<?php

declare(strict_types=1);

namespace Asm\EprelApiClientBundle\Tests\DependencyInjection;

use Asm\EprelApiClientBundle\DependencyInjection\Configuration;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Processor;

class ConfigurationTest extends TestCase
{
    public function testDefaultConfiguration(): void
    {
        $processor = new Processor();
        $config = $processor->processConfiguration(new Configuration(), []);

        $this->assertEquals([
            'api_key' => null,
            'uri' => 'https://eprel.ec.europa.eu/api',
            'assets_uri' => 'https://ec.europa.eu/assets/move-ener/eprel/EPREL%20Public/Nested-labels%20thumbnails/',
            'version' => 'latest',
            'cache_ttl' => 3600,
            'cache_service' => null,
            'logger_service' => null,
            'http_client_service' => null,
        ], $config);
    }
}
