<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Security;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use LumineAdmin\Security\LocalRedirectPath;

final class LocalRedirectPathTest extends TestCase
{
    #[DataProvider('safePathProvider')]
    public function testSafePathIsReturnedUnchanged(string $candidate): void
    {
        self::assertSame($candidate, LocalRedirectPath::sanitize($candidate));
    }

    public static function safePathProvider(): array
    {
        return [
            'root' => ['/'],
            'simple path' => ['/admin'],
            'query string with multiple params' => ['/admin/article?page=2&sort=title&dir=ASC'],
            'query string with literal brackets' => ['/admin/article?filters[status]=draft'],
            'query string with encoded brackets' => ['/admin/article?filters%5Bstatus%5D=draft'],
            'fragment' => ['/admin/article#top'],
            'repeated slash inside the path' => ['/a//b'],
            // Inert: browsers do not decode a remaining percent-escape in a path,
            // so this stays a same-origin path to "/%2F%2Fevil.com" literally.
            'encoded double slash is inert' => ['/%2F%2Fevil.com'],
            // Inert for the same reason: the backslash never leaves its encoded form.
            'encoded backslash is inert' => ['/%5Cevil.com'],
        ];
    }

    #[DataProvider('unsafePathProvider')]
    public function testUnsafePathIsRejected(string $candidate): void
    {
        self::assertNull(LocalRedirectPath::sanitize($candidate));
    }

    public static function unsafePathProvider(): array
    {
        return [
            'empty string' => [''],
            'no leading slash' => ['admin'],
            'http url' => ['http://evil.com'],
            'https url' => ['https://evil.com'],
            'javascript scheme' => ['javascript:alert(1)'],
            'protocol relative' => ['//evil.com'],
            'leading backslash' => ['/\evil.com'],
            'double backslash unc' => ['\\\\evil.com'],
            'backslash then slash' => ['\/evil.com'],
            'backslash mid path' => ['/admin\evil'],
            'tab before second slash' => ["/\t/evil.com"],
            'newline before second slash' => ["/\n/evil.com"],
            'carriage return before second slash' => ["/\r/evil.com"],
            'null byte before second slash' => ["/\x00/evil.com"],
            'vertical tab before second slash' => ["/\x0B/evil.com"],
            'form feed before second slash' => ["/\x0C/evil.com"],
            'unit separator before second slash' => ["/\x1F/evil.com"],
            'del before second slash' => ["/\x7F/evil.com"],
            'space before second slash' => ['/ /evil.com'],
            'leading space' => [' //evil.com'],
            'leading tab' => ["\t//evil.com"],
            'trailing newline' => ["/admin\n"],
            'non-breaking space before second slash' => ["/\u{00A0}/evil.com"],
            'fullwidth solidus' => ["/\u{FF0F}evil.com"],
            'non-ascii byte' => ['/é'],
        ];
    }
}
