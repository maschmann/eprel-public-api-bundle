<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Asm\EprelApiClient\EprelClient;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set('asm_eprel_api_client.client', EprelClient::class)
        ->arg('$params', [])
    ;

    $services->alias(EprelClient::class, 'asm_eprel_api_client.client');
};
