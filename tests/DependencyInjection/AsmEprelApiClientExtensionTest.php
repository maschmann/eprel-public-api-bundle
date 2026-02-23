<?php

declare(strict_types=1);

namespace Asm\EprelApiClientBundle\Tests\DependencyInjection;

use Asm\EprelApiClientBundle\DependencyInjection\AsmEprelApiClientExtension;
use PHPUnit\Framework\TestCase;

class AsmEprelApiClientExtensionTest extends TestCase
{
    public function testGetConfiguration(): void
    {
        $extension = new AsmEprelApiClientExtension();
        $this->assertNotNull(
            $extension->getConfiguration([], new \Symfony\Component\DependencyInjection\ContainerBuilder())
        );
    }
}
