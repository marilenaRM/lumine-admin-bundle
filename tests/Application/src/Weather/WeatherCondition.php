<?php

declare(strict_types=1);

namespace Sensiolabs\LumineAdminBundle\Tests\Application\Weather;

enum WeatherCondition: string
{
    case Sunny = 'Sunny';
    case Cloudy = 'Cloudy';
    case Rainy = 'Rainy';
    case Stormy = 'Stormy';
    case Snowy = 'Snowy';
}
