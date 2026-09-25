<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

/**
 * Marker interface implemented by the bundle's own bulk actions (BulkDeleteAction,
 * BulkForceDeleteAction), whose label is a translation key of the LumineAdminBundle
 * domain. A custom BulkActionInterface implementation (e.g. BulkAction) does not
 * implement this interface, and its label is translated in the application's default
 * domain instead, like column, row-action and link-action labels.
 */
interface BuiltInBulkActionInterface
{
}
