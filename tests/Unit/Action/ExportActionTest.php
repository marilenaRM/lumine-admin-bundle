<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Action;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Action\ActionPlacement;
use LumineAdmin\Action\ColorableActionInterface;
use LumineAdmin\Action\ExportAction;
use LumineAdmin\Action\PlaceableActionInterface;

final class ExportActionTest extends TestCase
{
    public function testDefaults(): void
    {
        $action = ExportAction::make();
        $this->assertSame('export', $action->getName());
        $this->assertSame('action.export', $action->getLabel());
        $this->assertSame('arrow-down-tray', $action->getIcon());
        $this->assertSame(ActionPlacement::List, $action->getPlacement());
        $this->assertSame('default', $action->getColor());
        $this->assertFalse($action->hasLabelOverride());
    }

    public function testWithLabel(): void
    {
        $action = ExportAction::make()->withLabel('My Export');
        $this->assertSame('My Export', $action->getLabel());
        $this->assertTrue($action->hasLabelOverride());
    }

    public function testWithIcon(): void
    {
        $action = ExportAction::make()->withIcon('download');
        $this->assertSame('download', $action->getIcon());
    }

    public function testWithPlacement(): void
    {
        $action = ExportAction::make()->withPlacement(ActionPlacement::Header);
        $this->assertSame(ActionPlacement::Header, $action->getPlacement());
    }

    public function testWithColor(): void
    {
        $action = ExportAction::make()->withColor('success');
        $this->assertSame('success', $action->getColor());
    }

    public function testWithColorInvalid(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ExportAction::make()->withColor('purple');
    }

    public function testDefaultsPreserved(): void
    {
        $action = ExportAction::make();
        $this->assertSame('action.export', $action->getLabel());
        $this->assertSame('arrow-down-tray', $action->getIcon());
        $this->assertSame(ActionPlacement::List, $action->getPlacement());
        $this->assertSame('default', $action->getColor());
    }

    public function testFluentChaining(): void
    {
        $action = ExportAction::make();
        $this->assertSame($action, $action->withLabel('X'));
        $this->assertSame($action, $action->withIcon('X'));
        $this->assertSame($action, $action->withPlacement(ActionPlacement::Header));
        $this->assertSame($action, $action->withColor('primary'));
    }

    public function testImplementsPlaceableInterface(): void
    {
        $this->assertInstanceOf(PlaceableActionInterface::class, ExportAction::make());
    }

    public function testImplementsColorableInterface(): void
    {
        $this->assertInstanceOf(ColorableActionInterface::class, ExportAction::make());
    }

    public function testHasFormatDefaultCsv(): void
    {
        $this->assertTrue(ExportAction::make()->hasFormat('csv'));
    }
}
