<?php

declare(strict_types=1);

namespace LumineAdmin\DataProvider\Criteria;

/**
 * Logical combinator joining the children of a {@see CompositeExpression}.
 */
enum Combinator: string
{
    case And = 'and';
    case Or = 'or';
}
