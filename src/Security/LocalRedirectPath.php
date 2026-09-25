<?php

declare(strict_types=1);

namespace LumineAdmin\Security;

/** @internal */
final class LocalRedirectPath
{
    /**
     * Validates a same-origin redirect path against a whitelist of characters,
     * rather than a blacklist of forbidden prefixes.
     *
     * A blacklist (reject `//`, reject a leading `\`, reject `\n`/`\r`, ...) has
     * to anticipate every normalisation a browser performs before it resolves a
     * relative URL — for instance a backslash is treated as a `/` in http(s)
     * URLs, so `/\evil.com` becomes the protocol-relative `//evil.com`, and a
     * TAB or other control character before the second `/` is silently
     * stripped. A whitelist sidesteps that arms race: it only ever accepts a
     * single leading `/` followed by printable ASCII, excluding backslash.
     *
     * The input is `$candidate` as PHP already decoded it once (from the query
     * string or a form field): this method does not attempt to mimic further
     * browser-side percent-decoding, since browsers do not decode a remaining
     * percent-escape inside a path.
     */
    public static function sanitize(string $candidate): ?string
    {
        return 1 === preg_match('#\A/(?![/\\\\])[\x21-\x5B\x5D-\x7E]*\z#', $candidate)
            ? $candidate
            : null;
    }
}
