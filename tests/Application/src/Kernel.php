<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Tests\Application;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function getProjectDir(): string
    {
        // src/Kernel.php → the test application root is tests/Application/.
        return \dirname(__DIR__);
    }
}
