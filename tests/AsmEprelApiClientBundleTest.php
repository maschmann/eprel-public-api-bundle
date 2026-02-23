<?php

declare(strict_types=1);

namespace Asm\EprelApiClientBundle\Tests;

use Asm\EprelApiClientBundle\AsmEprelApiClientBundle;
use Asm\EprelApiClientBundle\DependencyInjection\AsmEprelApiClientExtension;
use PHPUnit\Framework\TestCase;

class AsmEprelApiClientBundleTest extends TestCase
{
    public function testGetContainerExtension(): void
    {
        $bundle = new AsmEprelApiClientBundle();
        $this->assertInstanceOf(AsmEprelApiClientExtension::class, $bundle->getContainerExtension());
    }
}
