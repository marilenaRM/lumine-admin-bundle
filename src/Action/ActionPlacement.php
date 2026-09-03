<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

enum ActionPlacement: string
{
    case List = 'list';
    case Header = 'header';
}
