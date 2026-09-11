<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Application\Task;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Mutable record served entirely by TaskDataProvider — not a Doctrine entity.
 *
 * The counterpart of WeatherForecast: that DTO is readonly, which is precisely
 * why PropertyAccess cannot write it back on form submit and why WeatherResource
 * is show-only. This one is writable, so the full CRUD path can be exercised.
 *
 * Properties are public because InMemoryCriteriaEvaluator reads record values as
 * `$record->{$property}` from static scope: a private property would silently
 * evaluate to null there (PHP's `??` follows isset() semantics for inaccessible
 * properties), so every filter and the list's default `e.id DESC` sort would
 * degrade to a no-op instead of failing loudly.
 *
 * Validation comes from Validator attributes only — there is no Doctrine mapping
 * to infer anything from.
 */
final class Task
{
    public ?int $id = null;

    #[Assert\NotBlank(message: 'A task needs a title.')]
    #[Assert\Length(max: 120)]
    public string $title = '';

    public bool $urgent = false;

    #[Assert\NotNull]
    public TaskStatus $status = TaskStatus::Todo;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function __toString(): string
    {
        return $this->title;
    }
}
