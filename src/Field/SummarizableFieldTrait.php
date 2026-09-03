<?php

declare(strict_types=1);

namespace LumineAdmin\Field;

use LumineAdmin\Table\TableSummary;

trait SummarizableFieldTrait
{
    private ?TableSummary $summary = null;

    public function summarize(string|TableSummary $summary = 'sum'): static
    {
        $this->summary = \is_string($summary) ? TableSummary::from($summary) : $summary;

        return $this;
    }

    public function getSummary(): ?TableSummary
    {
        return $this->summary;
    }
}
