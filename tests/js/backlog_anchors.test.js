import { describe, it, expect } from 'vitest';
import GithubSlugger from 'github-slugger';
import { readFileSync } from 'node:fs';
import { fileURLToPath, URL as NodeURL } from 'node:url';

// jsdom (the configured test environment) replaces the global `URL` with its
// own whatwg-url class; Node's `URL` guarantees fileURLToPath() a file:// URL
// whatever environment a future vitest config change selects.
const backlogPath = fileURLToPath(new NodeURL('../../BACKLOG.md', import.meta.url));
const text = readFileSync(backlogPath, 'utf8');
const lines = text.split('\n');

// GitHub creates no anchors for `### `-shaped lines inside fenced code blocks
// and renders no links from `](#...)` text there — exclude those lines.
const fencedLines = new Set();
{
    let fence = null;
    lines.forEach((line, index) => {
        const marker = line.match(/^\s*(`{3,}|~{3,})/);
        if (marker && fence === null) {
            fence = marker[1][0];
            fencedLines.add(index);
            return;
        }
        if (fence !== null) {
            fencedLines.add(index);
            if (marker && marker[1][0] === fence) {
                fence = null;
            }
        }
    });
}

function collectHeadingSlugs(fileLines) {
    const slugger = new GithubSlugger();
    const slugs = new Set();

    fileLines.forEach((line, index) => {
        if (fencedLines.has(index)) {
            return;
        }
        const match = line.match(/^(#{1,6})\s+(.*)$/);
        if (!match) {
            return;
        }
        // github-slugger is stateful: a repeated heading gets a `-1`, `-2`... suffix,
        // which IS a valid anchor GitHub renders for the 2nd+ occurrence.
        slugs.add(slugger.slug(match[2]));
    });

    return slugs;
}

function collectAnchorLinks(fileText) {
    const linkRe = /\]\(#([^)]*)\)/g;
    const links = [];
    let match;

    while ((match = linkRe.exec(fileText)) !== null) {
        const lineNo = fileText.slice(0, match.index).split('\n').length;
        if (fencedLines.has(lineNo - 1)) {
            continue;
        }
        links.push({ fragment: match[1], lineNo });
    }

    return links;
}

describe('BACKLOG.md internal anchor links', () => {
    it('every ](#...) link resolves to a real heading anchor computed by github-slugger', () => {
        const validSlugs = collectHeadingSlugs(lines);
        const links = collectAnchorLinks(text);

        expect(links.length).toBeGreaterThan(0);

        const deadLinks = links.filter((link) => !validSlugs.has(link.fragment));

        if (deadLinks.length > 0) {
            const details = deadLinks
                .map((link) => `  line ${link.lineNo}: #${link.fragment}`)
                .join('\n');
            throw new Error(
                `${deadLinks.length} dead anchor link(s) in BACKLOG.md (fragment matches no heading slug):\n${details}`
            );
        }
    });

    it('no ticket heading reuses an already-allocated BKL id', () => {
        // Two branches cut from the same main snapshot both pick "the next free
        // number" and git merges the duplicate headings without a warning — the
        // one historical case (BKL-241, twice verbatim) is pinned as tolerated.
        const counts = new Map();

        lines.forEach((line, index) => {
            if (fencedLines.has(index)) {
                return;
            }
            const match = line.match(/^###\s+(BKL-[0-9]+(?:-[\w-]+)*)\s/);
            if (match) {
                counts.set(match[1], (counts.get(match[1]) ?? 0) + 1);
            }
        });

        const tolerated = new Map([['BKL-241', 2]]);
        const collisions = [...counts]
            .filter(([id, count]) => count > (tolerated.get(id) ?? 1))
            .map(([id, count]) => `  ${id} × ${count}`);

        expect(counts.size).toBeGreaterThan(0);

        if (collisions.length > 0) {
            throw new Error(
                `BKL id(s) allocated to more than one ticket heading in BACKLOG.md:\n${collisions.join('\n')}`
            );
        }
    });
});
