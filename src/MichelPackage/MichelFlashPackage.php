<?php

declare(strict_types=1);

/**
 * Michel Flash Package
 *
 * @package    MichelFlash
 * @author     Michel.F
 * @license    MIT
 *
 * Flash package definition for the framework
 */

namespace Michel\Flash\MichelPackage;

use Michel\Flash\Flash;
use Michel\Package\PackageInterface;
use Psr\Container\ContainerInterface;

final class MichelFlashPackage implements PackageInterface
{
    public function getDefinitions(): array
    {
        return [
            Flash::class => static function (ContainerInterface $container) {
                if (interface_exists(\Michel\Session\Storage\SessionStorageInterface::class) && $container->has(\Michel\Session\Storage\SessionStorageInterface::class)) {
                    $session = $container->get(\Michel\Session\Storage\SessionStorageInterface::class);
                } else {
                    $session = $_SESSION ?? [];
                }

                return new Flash($session);
            }
        ];
    }

    public function getParameters(): array
    {
        return [];
    }

    public function getRoutes(): array
    {
        return [];
    }

    public function getListeners(): array
    {
        return [];
    }

    public function getControllerSources(): array
    {
        return [];
    }

    public function getCommandSources(): array
    {
        return [];
    }
}
