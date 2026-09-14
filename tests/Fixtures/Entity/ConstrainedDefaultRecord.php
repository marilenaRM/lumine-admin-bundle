<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Entity;

use Symfony\Component\Validator\Constraints as Assert;

class ConstrainedDefaultRecord
{
    #[Assert\GreaterThan(0)]
    private string $amount = '0.00';

    #[Assert\NotBlank(groups: ['strict'])]
    private string $reference = '';

    private string $label = 'ok';

    public function getAmount(): string { return $this->amount; }
    public function setAmount(string $amount): static { $this->amount = $amount; return $this; }

    public function getReference(): string { return $this->reference; }
    public function setReference(string $reference): static { $this->reference = $reference; return $this; }

    public function getLabel(): string { return $this->label; }
    public function setLabel(string $label): static { $this->label = $label; return $this; }
}
