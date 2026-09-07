<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Stimulus;

use PHPUnit\Framework\TestCase;

final class StimulusLazyLoadingTest extends TestCase
{
    private const string CONTROLLERS_DIR = __DIR__ . '/../../../assets/controllers';

    // Templates whose data-controller elements are rendered unconditionally on every
    // page: their controllers' chunks download everywhere regardless of the lazy
    // marker, so lazy would only open a non-binding window between first paint and
    // chunk resolution.
    private const array GLOBAL_TEMPLATES = [
        __DIR__ . '/../../../templates/layout.html.twig',
        __DIR__ . '/../../../templates/components/FlashMessages.html.twig',
        __DIR__ . '/../../../templates/components/NotificationsPanel.html.twig',
    ];

    private const array EAGER_CONTROLLERS = [
        'lumine_layout_controller.js',
        'lumine_confirm_modal_controller.js',
        'lumine_inline_create_controller.js',
        'lumine_modal_action_controller.js',
        'lumine_modal_crud_controller.js',
        'lumine_notifications_controller.js',
        'lumine_toast_controller.js',
    ];

    private const array LAZY_CONTROLLERS = [
        'chart_controller.js',
        'lumine_autocomplete_controller.js',
        'lumine_builder_controller.js',
        'lumine_bulk_controller.js',
        'lumine_clipboard_controller.js',
        'lumine_code_editor_controller.js',
        'lumine_collapsible_controller.js',
        'lumine_collection_controller.js',
        'lumine_dirty_form_controller.js',
        'lumine_dropdown_controller.js',
        'lumine_form_guard_controller.js',
        'lumine_nav_group_controller.js',
        'lumine_media_upload_controller.js',
        'lumine_password_controller.js',
        'lumine_reactive_form_controller.js',
        'lumine_reorder_controller.js',
        'lumine_repeater_controller.js',
        'lumine_rich_text_controller.js',
        'lumine_row_link_controller.js',
        'lumine_shortcuts_controller.js',
        'lumine_slug_controller.js',
        'lumine_table_columns_controller.js',
        'lumine_tabs_controller.js',
        'lumine_tags_controller.js',
        'lumine_toggle_controller.js',
        'lumine_wizard_controller.js',
    ];

    public function testLazyControllersHaveAnnotation(): void
    {
        foreach (self::LAZY_CONTROLLERS as $filename) {
            $path = self::CONTROLLERS_DIR . '/' . $filename;
            $this->assertFileExists($path);
            $this->assertStringContainsString(
                "/* stimulusFetch: 'lazy' */",
                file_get_contents($path),
                "Controller $filename should have stimulusFetch: 'lazy' annotation.",
            );
        }
    }

    public function testEagerControllersHaveNoLazyAnnotation(): void
    {
        foreach (self::EAGER_CONTROLLERS as $filename) {
            $path = self::CONTROLLERS_DIR . '/' . $filename;
            $this->assertFileExists($path);
            $this->assertStringNotContainsString(
                "/* stimulusFetch: 'lazy' */",
                file_get_contents($path),
                "Controller $filename must remain eager — do not add stimulusFetch: 'lazy'.",
            );
        }
    }

    public function testAllControllersAreClassified(): void
    {
        $allFiles = array_map('basename', glob(self::CONTROLLERS_DIR . '/*.js') ?: []);
        $classified = array_merge(self::EAGER_CONTROLLERS, self::LAZY_CONTROLLERS);

        $unclassified = array_diff($allFiles, $classified);
        $this->assertEmpty(
            $unclassified,
            'New controllers must be explicitly classified as eager or lazy: ' . implode(', ', $unclassified),
        );
    }

    public function testControllersOnGlobalMountPointsAreEager(): void
    {
        foreach (self::GLOBAL_TEMPLATES as $templatePath) {
            $this->assertFileExists($templatePath);
            $content = file_get_contents($templatePath);

            $this->assertMatchesRegularExpression(
                '/data-controller="([^"]+)"/',
                $content,
                "No data-controller attribute found in $templatePath — the guard would be vacuous.",
            );

            preg_match_all('/data-controller="([^"]+)"/', $content, $matches);
            $identifiers = [];
            foreach ($matches[1] as $attributeValue) {
                array_push($identifiers, ...preg_split('/\s+/', trim($attributeValue)));
            }

            // Only `lumine-*` identifiers are this bundle's own controllers; a global
            // template could in principle also declare a third-party or app-level
            // controller, which is out of this guard's scope.
            $lumineIdentifiers = array_values(array_filter(
                $identifiers,
                static fn (string $identifier): bool => str_starts_with($identifier, 'lumine-'),
            ));
            $this->assertNotEmpty(
                $lumineIdentifiers,
                "No lumine-* controller identifier found in $templatePath — the guard would be vacuous.",
            );

            foreach ($lumineIdentifiers as $identifier) {
                $filename = str_replace('-', '_', $identifier) . '_controller.js';
                $path = self::CONTROLLERS_DIR . '/' . $filename;

                $this->assertFileExists($path, "Controller $filename declared in $templatePath does not exist.");
                $this->assertContains(
                    $filename,
                    self::EAGER_CONTROLLERS,
                    "Controller $filename is declared on a global mount point ($templatePath) and must be eager.",
                );
                $this->assertStringNotContainsString(
                    "/* stimulusFetch: 'lazy' */",
                    file_get_contents($path),
                    "Controller $filename is declared on a global mount point ($templatePath) and must not carry the lazy marker.",
                );
            }
        }
    }
}
