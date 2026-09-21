<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Form\EventListener;

use LumineAdmin\Field\NumberField;
use LumineAdmin\Form\EventListener\ComputedFieldListener;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\Forms;
use Symfony\Component\PropertyAccess\PropertyAccessor;

final class ComputedFieldListenerTest extends TestCase
{
    public function testSubmittedWatchedValueProducesComputedValueAndIsVisibleAtPostSubmit(): void
    {
        $accessor = new PropertyAccessor();
        $dailyRateField = NumberField::make('dailyRate');
        $amountField = NumberField::make('amount')->withComputedFrom(
            ['dailyRate'],
            static fn (array $v): float => (float) ($v['dailyRate'] ?? 0) * 2,
        );

        $builder = Forms::createFormFactory()->createBuilder(FormType::class, new ComputedFieldListenerFixture(), [
            'data_class' => ComputedFieldListenerFixture::class,
        ]);
        $builder->add($dailyRateField->getName(), $dailyRateField->getFormType(), $dailyRateField->getFormOptions());
        $builder->add($amountField->getName(), $amountField->getFormType(), $amountField->getFormOptions());
        $builder->addEventSubscriber(new ComputedFieldListener([$dailyRateField, $amountField], $accessor));

        $capturedAtPostSubmit = null;
        $builder->addEventListener(FormEvents::POST_SUBMIT, static function (FormEvent $event) use (&$capturedAtPostSubmit): void {
            $capturedAtPostSubmit = $event->getForm()->getData()->getAmount();
        });

        $form = $builder->getForm();
        $form->submit(['dailyRate' => '10', 'amount' => '']);

        self::assertSame(20.0, $form->getData()->getAmount());
        self::assertSame(20.0, $capturedAtPostSubmit, 'POST_SUBMIT must see the value recomputed at SUBMIT, pinning the ordering validation relies on.');
    }

    public function testWatchedFieldNotOnFormContributesItsStoredValue(): void
    {
        $accessor = new PropertyAccessor();
        $fixture = new ComputedFieldListenerFixture();
        $fixture->billingType = 'hourly';

        $amountField = NumberField::make('amount')->withComputedFrom(
            ['billingType'],
            static fn (array $v): float => ($v['billingType'] ?? '') === 'hourly' ? 100.0 : 0.0,
        );

        $builder = Forms::createFormFactory()->createBuilder(FormType::class, $fixture, [
            'data_class' => ComputedFieldListenerFixture::class,
        ]);
        // billingType is deliberately not added as a child: it was removed from the form
        // (hideOnForm()/setPermission() denial), so the listener must read it off the object.
        $builder->add($amountField->getName(), $amountField->getFormType(), $amountField->getFormOptions());
        $builder->addEventSubscriber(new ComputedFieldListener([$amountField], $accessor));

        $form = $builder->getForm();
        $form->submit(['amount' => '']);

        self::assertSame(100.0, $form->getData()->getAmount());
    }

    public function testComputedFieldLeftOutOfTheListenerListIsNotWritten(): void
    {
        $accessor = new PropertyAccessor();
        $dailyRateField = NumberField::make('dailyRate');
        $amountField = NumberField::make('amount')->withComputedFrom(
            ['dailyRate'],
            static fn (array $v): float => (float) ($v['dailyRate'] ?? 0) * 2,
        );
        $totalField = NumberField::make('total')->withComputedFrom(
            ['dailyRate'],
            static fn (array $v): float => (float) ($v['dailyRate'] ?? 0) * 3,
        );

        $builder = Forms::createFormFactory()->createBuilder(FormType::class, new ComputedFieldListenerFixture(), [
            'data_class' => ComputedFieldListenerFixture::class,
        ]);
        $builder->add($dailyRateField->getName(), $dailyRateField->getFormType(), $dailyRateField->getFormOptions());
        $builder->add($amountField->getName(), $amountField->getFormType(), $amountField->getFormOptions());
        $builder->add($totalField->getName(), $totalField->getFormType(), $totalField->getFormOptions());
        // totalField is intentionally excluded from the listener's own field list.
        $builder->addEventSubscriber(new ComputedFieldListener([$dailyRateField, $amountField], $accessor));

        $form = $builder->getForm();
        $form->submit(['dailyRate' => '10', 'amount' => '', 'total' => '']);

        self::assertSame(20.0, $form->getData()->getAmount());
        self::assertNull($form->getData()->getTotal());
    }

    public function testComputedFieldWatchingAnotherComputedFieldSeesItsPreSubmitStoredValue(): void
    {
        $accessor = new PropertyAccessor();
        $fixture = new ComputedFieldListenerFixture();
        $fixture->setAmount(5.0);

        $dailyRateField = NumberField::make('dailyRate');
        $amountField = NumberField::make('amount')->withComputedFrom(
            ['dailyRate'],
            static fn (array $v): float => (float) ($v['dailyRate'] ?? 0) * 2,
        );
        $totalField = NumberField::make('total')->withComputedFrom(
            ['amount'],
            static fn (array $v): float => (float) ($v['amount'] ?? 0) * 10,
        );

        $builder = Forms::createFormFactory()->createBuilder(FormType::class, $fixture, [
            'data_class' => ComputedFieldListenerFixture::class,
        ]);
        $builder->add($dailyRateField->getName(), $dailyRateField->getFormType(), $dailyRateField->getFormOptions());
        $builder->add($amountField->getName(), $amountField->getFormType(), $amountField->getFormOptions());
        $builder->add($totalField->getName(), $totalField->getFormType(), $totalField->getFormOptions());
        $builder->addEventSubscriber(new ComputedFieldListener([$dailyRateField, $amountField, $totalField], $accessor));

        $form = $builder->getForm();
        $form->submit(['dailyRate' => '10', 'amount' => '', 'total' => '']);

        self::assertSame(20.0, $form->getData()->getAmount());
        self::assertSame(50.0, $form->getData()->getTotal(), 'total must be computed from amount\'s pre-submit stored value (5.0), not the 20.0 just recomputed for amount in this same pass.');
    }

    public function testComputedFieldWithoutSetterIsSkippedWithoutException(): void
    {
        $accessor = new PropertyAccessor();
        $dailyRateField = NumberField::make('dailyRate');
        $bonusField = NumberField::make('bonus')->withComputedFrom(
            ['dailyRate'],
            static fn (array $v): float => (float) ($v['dailyRate'] ?? 0) * 5,
        );
        $amountField = NumberField::make('amount')->withComputedFrom(
            ['dailyRate'],
            static fn (array $v): float => (float) ($v['dailyRate'] ?? 0) * 2,
        );

        $builder = Forms::createFormFactory()->createBuilder(FormType::class, new ComputedFieldListenerFixture(), [
            'data_class' => ComputedFieldListenerFixture::class,
        ]);
        $builder->add($dailyRateField->getName(), $dailyRateField->getFormType(), $dailyRateField->getFormOptions());
        $builder->add($bonusField->getName(), $bonusField->getFormType(), $bonusField->getFormOptions());
        $builder->add($amountField->getName(), $amountField->getFormType(), $amountField->getFormOptions());
        $builder->addEventSubscriber(new ComputedFieldListener([$dailyRateField, $bonusField, $amountField], $accessor));

        $form = $builder->getForm();
        $form->submit(['dailyRate' => '10', 'bonus' => '', 'amount' => '']);

        self::assertNull($form->getData()->getBonus());
        self::assertSame(20.0, $form->getData()->getAmount());
    }
}

final class ComputedFieldListenerFixture
{
    public ?string $billingType = null;
    private ?float $dailyRate = null;
    private ?float $amount = null;
    private ?float $total = null;
    private ?float $bonus = null;

    public function getDailyRate(): ?float
    {
        return $this->dailyRate;
    }

    public function setDailyRate(?float $dailyRate): void
    {
        $this->dailyRate = $dailyRate;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): void
    {
        $this->amount = $amount;
    }

    public function getTotal(): ?float
    {
        return $this->total;
    }

    public function setTotal(?float $total): void
    {
        $this->total = $total;
    }

    // No setter: this computed field must be skipped by isWritable(), not written.
    public function getBonus(): ?float
    {
        return $this->bonus;
    }
}
