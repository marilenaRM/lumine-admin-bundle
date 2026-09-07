<?php

declare(strict_types=1);

namespace LumineAdmin\Field;

final class Tab
{
    private ?string $description = null;
    private int $columns = 1;

    /** @param FieldOrSectionInterface[] $fields */
    private function __construct(
        private readonly string $label,
        private readonly array $fields = [],
    ) {}

    /** @param FieldOrSectionInterface[] $fields */
    public static function make(string $label, array $fields = []): self
    {
        return new self($label, $fields);
    }

    public function withDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function withColumns(int $n): self
    {
        $this->columns = max(1, $n);

        return $this;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getColumns(): int
    {
        return $this->columns;
    }

    /** @return FieldOrSectionInterface[] */
    public function getFields(): array
    {
        return $this->fields;
    }
}
