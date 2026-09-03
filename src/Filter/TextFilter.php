<?php

declare(strict_types=1);

namespace LumineAdmin\Filter;

use LumineAdmin\DataProvider\Criteria\Comparison;
use LumineAdmin\DataProvider\Criteria\Operator;
use LumineAdmin\DataProvider\DataQueryInterface;

final class TextFilter extends AbstractFilter
{
    public function apply(DataQueryInterface $query, mixed $value): void
    {
        $query->where(new Comparison(
            sprintf('%s.%s', $this->getAlias(), $this->getField()),
            Operator::Contains,
            (string) $value,
        ));
    }
}
