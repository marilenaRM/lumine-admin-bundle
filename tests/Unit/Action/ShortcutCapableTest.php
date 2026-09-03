<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Action;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Action\CreateAction;
use LumineAdmin\Action\DeleteAction;
use LumineAdmin\Action\EditAction;
use LumineAdmin\Action\ModalAction;
use LumineAdmin\Action\RowAction;
use LumineAdmin\Action\ShortcutCapableInterface;
use LumineAdmin\Action\ShowAction;

final class ShortcutCapableTest extends TestCase
{
    // ------------------------------------------------------------------
    // CreateAction
    // ------------------------------------------------------------------

    public function testCreateActionImplementsShortcutCapableInterface(): void
    {
        self::assertInstanceOf(ShortcutCapableInterface::class, CreateAction::make());
    }

    public function testCreateActionGetShortcutReturnsNullByDefault(): void
    {
        self::assertNull(CreateAction::make()->getShortcut());
    }

    public function testCreateActionWithShortcutIsFluentAndStoresValue(): void
    {
        $action = CreateAction::make();
        $same = $action->withShortcut('ctrl+shift+p');

        self::assertSame($action, $same);
        self::assertSame('ctrl+shift+p', $action->getShortcut());
    }

    // ------------------------------------------------------------------
    // RowAction
    // ------------------------------------------------------------------

    public function testRowActionImplementsShortcutCapableInterface(): void
    {
        self::assertInstanceOf(ShortcutCapableInterface::class, RowAction::make('test'));
    }

    public function testRowActionGetShortcutReturnsNullByDefault(): void
    {
        self::assertNull(RowAction::make('test')->getShortcut());
    }

    public function testRowActionWithShortcutIsFluentAndStoresValue(): void
    {
        $action = RowAction::make('test');
        $same = $action->withShortcut('ctrl+shift+p');

        self::assertSame($action, $same);
        self::assertSame('ctrl+shift+p', $action->getShortcut());
    }

    // ------------------------------------------------------------------
    // ModalAction
    // ------------------------------------------------------------------

    public function testModalActionImplementsShortcutCapableInterface(): void
    {
        self::assertInstanceOf(ShortcutCapableInterface::class, ModalAction::make('test'));
    }

    public function testModalActionGetShortcutReturnsNullByDefault(): void
    {
        self::assertNull(ModalAction::make('test')->getShortcut());
    }

    public function testModalActionWithShortcutIsFluentAndStoresValue(): void
    {
        $action = ModalAction::make('test');
        $same = $action->withShortcut('ctrl+shift+p');

        self::assertSame($action, $same);
        self::assertSame('ctrl+shift+p', $action->getShortcut());
    }

    // ------------------------------------------------------------------
    // EditAction / DeleteAction / ShowAction — inherit from AbstractAction
    // ------------------------------------------------------------------

    public function testEditActionImplementsShortcutCapableInterface(): void
    {
        self::assertInstanceOf(ShortcutCapableInterface::class, EditAction::make());
    }

    public function testDeleteActionImplementsShortcutCapableInterface(): void
    {
        self::assertInstanceOf(ShortcutCapableInterface::class, DeleteAction::make());
    }

    public function testShowActionImplementsShortcutCapableInterface(): void
    {
        self::assertInstanceOf(ShortcutCapableInterface::class, ShowAction::make());
    }
}
