<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Field;

use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\FieldPermissionValidationConflictException;
use LumineAdmin\Field\FieldPermissionValidationGuard;
use LumineAdmin\Field\TextField;
use LumineAdmin\Tests\Fixtures\Entity\ConstrainedDefaultRecord;
use PHPUnit\Framework\Attributes\RequiresMethod;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\ValidatorBuilder;

final class FieldPermissionValidationGuardTest extends TestCase
{
    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        $this->validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
    }

    private function createSecurity(bool $granted): Security&\PHPUnit\Framework\MockObject\MockObject
    {
        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturn($granted);

        return $security;
    }

    public function testDeniedFieldViolatingADefaultGroupConstraintThrows(): void
    {
        $security = $this->createSecurity(false);
        $collection = FieldCollection::make([TextField::make('amount')->setPermission('ROLE_X')]);
        $guard = new FieldPermissionValidationGuard($security, $this->validator, true);

        try {
            $guard->assertNoUnfixableViolation($collection, new ConstrainedDefaultRecord(), []);
            self::fail('Expected FieldPermissionValidationConflictException to be thrown.');
        } catch (FieldPermissionValidationConflictException $e) {
            self::assertStringContainsString('amount', $e->getMessage());
            self::assertStringContainsString('This value should be greater than 0.', $e->getMessage());
        }
    }

    public function testSameCollectionWithPermissionGrantedThrowsNothing(): void
    {
        $security = $this->createSecurity(true);
        $collection = FieldCollection::make([TextField::make('amount')->setPermission('ROLE_X')]);
        $guard = new FieldPermissionValidationGuard($security, $this->validator, true);

        $guard->assertNoUnfixableViolation($collection, new ConstrainedDefaultRecord(), []);

        $this->addToAssertionCount(1);
    }

    public function testDeniedFieldSatisfyingItsConstraintsThrowsNothing(): void
    {
        $security = $this->createSecurity(false);
        $collection = FieldCollection::make([TextField::make('amount')->setPermission('ROLE_X')]);
        $guard = new FieldPermissionValidationGuard($security, $this->validator, true);

        $entity = (new ConstrainedDefaultRecord())->setAmount('10.00');
        $guard->assertNoUnfixableViolation($collection, $entity, []);

        $this->addToAssertionCount(1);
    }

    public function testDeniedFieldWithNoConstraintThrowsNothing(): void
    {
        $security = $this->createSecurity(false);
        $collection = FieldCollection::make([TextField::make('label')->setPermission('ROLE_X')]);
        $guard = new FieldPermissionValidationGuard($security, $this->validator, true);

        $guard->assertNoUnfixableViolation($collection, new ConstrainedDefaultRecord(), []);

        $this->addToAssertionCount(1);
    }

    public function testGroupOnlyConstraintIsNotReportedWithoutValidationGroupsOption(): void
    {
        $security = $this->createSecurity(false);
        $collection = FieldCollection::make([TextField::make('reference')->setPermission('ROLE_X')]);
        $guard = new FieldPermissionValidationGuard($security, $this->validator, true);

        $guard->assertNoUnfixableViolation($collection, new ConstrainedDefaultRecord(), []);

        $this->addToAssertionCount(1);
    }

    public function testGroupOnlyConstraintIsReportedWhenItsGroupIsActive(): void
    {
        $security = $this->createSecurity(false);
        $collection = FieldCollection::make([TextField::make('reference')->setPermission('ROLE_X')]);
        $guard = new FieldPermissionValidationGuard($security, $this->validator, true);

        $this->expectException(FieldPermissionValidationConflictException::class);

        $guard->assertNoUnfixableViolation($collection, new ConstrainedDefaultRecord(), ['validation_groups' => ['strict']]);
    }

    public function testUnresolvableClosureGroupsStaysSilent(): void
    {
        $security = $this->createSecurity(false);
        $collection = FieldCollection::make([TextField::make('amount')->setPermission('ROLE_X')]);
        $guard = new FieldPermissionValidationGuard($security, $this->validator, true);

        $guard->assertNoUnfixableViolation($collection, new ConstrainedDefaultRecord(), [
            'validation_groups' => static fn () => ['strict'],
        ]);

        $this->addToAssertionCount(1);
    }

    public function testDebugDisabledThrowsNothingEvenOnAGenuineConflict(): void
    {
        $security = $this->createSecurity(false);
        $collection = FieldCollection::make([TextField::make('amount')->setPermission('ROLE_X')]);
        $guard = new FieldPermissionValidationGuard($security, $this->validator, false);

        $guard->assertNoUnfixableViolation($collection, new ConstrainedDefaultRecord(), []);

        $this->addToAssertionCount(1);
    }

    public function testNullValidatorThrowsNothing(): void
    {
        $security = $this->createSecurity(false);
        $collection = FieldCollection::make([TextField::make('amount')->setPermission('ROLE_X')]);
        $guard = new FieldPermissionValidationGuard($security, null, true);

        $guard->assertNoUnfixableViolation($collection, new ConstrainedDefaultRecord(), []);

        $this->addToAssertionCount(1);
    }

    #[RequiresMethod(ValidatorBuilder::class, 'enablePropertyMetadataExistenceCheck')]
    public function testFieldNamingNoMappedPropertyIsSkippedWhenTheValidatorChecksPropertyExistence(): void
    {
        $validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->enablePropertyMetadataExistenceCheck()
            ->getValidator();
        $security = $this->createSecurity(false);
        $collection = FieldCollection::make([TextField::make('notAProperty')->setPermission('ROLE_X')]);
        $guard = new FieldPermissionValidationGuard($security, $validator, true);

        $guard->assertNoUnfixableViolation($collection, new ConstrainedDefaultRecord(), []);

        $this->addToAssertionCount(1);
    }
}
