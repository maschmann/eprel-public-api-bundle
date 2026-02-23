<?php

declare(strict_types=1);

namespace Asm\EprelApiClientBundle;

use Asm\EprelApiClientBundle\DependencyInjection\AsmEprelApiClientExtension;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

class AsmEprelApiClientBundle extends AbstractBundle
{
    public function getContainerExtension(): ?ExtensionInterface
    {
        return new AsmEprelApiClientExtension();
    }
}
