<?php

declare(strict_types=1);

namespace LumineAdmin\Field;

final class Tabs implements FieldOrSectionInterface
{
    /** @var Tab[] */
    private array $tabs = [];

    private function __construct() {}

    public static function make(): self
    {
        return new self();
    }

    /** @param FieldInterface[] $fields */
    public function tab(string $label, array $fields = [], ?string $description = null, ?int $columns = null): self
    {
        $tab = Tab::make($label, $fields);

        if ($description !== null) {
            $tab->withDescription($description);
        }

        if ($columns !== null) {
            $tab->withColumns($columns);
        }

        return $this->addTab($tab);
    }

    public function addTab(Tab $tab): self
    {
        $this->tabs[] = $tab;

        return $this;
    }

    /** @return Tab[] */
    public function getTabs(): array
    {
        return $this->tabs;
    }
}
