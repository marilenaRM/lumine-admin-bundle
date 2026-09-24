<?php

declare(strict_types=1);

namespace LumineAdmin\Infolist;

use Symfony\Component\PropertyAccess\PropertyAccessorInterface;

abstract class AbstractEntry implements EntryInterface
{
    private ?string $label = null;
    private string $placeholder = '—';
    private int $columnSpan = 1;
    private ?\Closure $stateCallback = null;
    private ?\Closure $formatCallback = null;
    private ?\Closure $displayCallback = null;

    final public function __construct(private readonly string $name)
    {
        if ('' === trim($name)) {
            throw new \InvalidArgumentException('An infolist entry name must not be empty.');
        }
    }

    public static function make(string $name): static
    {
        return new static($name);
    }

    public function label(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function placeholder(string $placeholder): static
    {
        $this->placeholder = $placeholder;

        return $this;
    }

    public function columnSpan(int $columnSpan): static
    {
        if ($columnSpan < 1 || $columnSpan > 4) {
            throw new \InvalidArgumentException('An infolist entry column span must be between 1 and 4.');
        }

        $this->columnSpan = $columnSpan;

        return $this;
    }

    public function stateUsing(\Closure $callback): static
    {
        $this->stateCallback = $callback;

        return $this;
    }

    public function formatStateUsing(\Closure $callback): static
    {
        $this->formatCallback = $callback;

        return $this;
    }

    public function displayStateUsing(\Closure $callback): static
    {
        $this->displayCallback = $callback;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLabel(): string
    {
        if (null !== $this->label) {
            return $this->label;
        }

        $words = preg_split('/(?=[A-Z])/', $this->name);

        return ucfirst(implode(' ', array_filter($words ?: [])));
    }

    public function getPlaceholder(): string
    {
        return $this->placeholder;
    }

    public function getColumnSpan(): int
    {
        return $this->columnSpan;
    }

    public function resolveState(object $record, PropertyAccessorInterface $accessor): mixed
    {
        if (null !== $this->stateCallback) {
            $state = ($this->stateCallback)($record);
        } else {
            try {
                $state = $accessor->getValue($record, $this->name);
            } catch (\Throwable $exception) {
                throw new \LogicException(sprintf(
                    'Unable to read infolist entry "%s" from record "%s". Configure stateUsing() for computed values.',
                    $this->name,
                    $record::class,
                ), 0, $exception);
            }
        }

        if (null !== $this->formatCallback) {
            $state = ($this->formatCallback)($state, $record);
        }

        return $this->normalizeState($state, $record, $accessor);
    }

    protected function normalizeState(mixed $state, object $record, PropertyAccessorInterface $accessor): mixed
    {
        return $state;
    }

    protected function resolveDisplayState(mixed $state, object $record): mixed
    {
        return null !== $this->displayCallback ? ($this->displayCallback)($state, $record) : $state;
    }

    protected function hasDisplayCallback(): bool
    {
        return null !== $this->displayCallback;
    }

    /** @return array<string, mixed> */
    public function buildRenderedData(object $record, PropertyAccessorInterface $accessor): array
    {
        $state = $this->resolveState($record, $accessor);
        $display = $this->resolveDisplayState($state, $record);

        return [
            'entry' => $this,
            'state' => InfolistRenderer::normalizeState($display),
            '_display_state' => $display,
            '_display_from_callback' => $this->hasDisplayCallback(),
            'empty' => null === $state || '' === $state || [] === $state,
            'type' => 'text',
        ];
    }
}
