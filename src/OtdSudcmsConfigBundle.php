<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle;

use Otd\SudcmsConfigBundle\DependencyInjection\OtdSudcmsConfigExtension;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class OtdSudcmsConfigBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public function getContainerExtension(): ?ExtensionInterface
    {
        return new OtdSudcmsConfigExtension();
    }
}
