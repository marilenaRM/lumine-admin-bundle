import { describe, it, expect } from 'vitest';
import { readFileSync } from 'node:fs';
import { fileURLToPath, URL as NodeURL } from 'node:url';

// jsdom (the configured test environment) replaces the global `URL` with its
// own whatwg-url class; Node's `URL` guarantees fileURLToPath() a file:// URL
// whatever environment a future vitest config change selects.
const backlogPath = fileURLToPath(new NodeURL('../../BACKLOG.md', import.meta.url));
const lines = readFileSync(backlogPath, 'utf8').split('\n');

// The header narrative on line 3 quotes grep patterns as inline code, and those
// patterns are deliberately half-open (`instanceof('Sensiolabs` matches both
// `is instanceof(` and `is not instanceof(`). A raw count over the line is
// therefore permanently off by -2 and says nothing about the prose. Strip code
// before counting, or this guard just reproduces the false alarm it exists to
// retire.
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

// A run of N backticks opens an inline code span and the next run of exactly N
// closes it, so the delimiter length has to be captured and back-referenced.
function stripInlineCode(line) {
    return line.replace(/(`+)[\s\S]*?\1/g, '');
}

// Checked per line rather than per file: a whole-file count lets two opposite
// errors cancel out and loses the line number that makes a failure actionable.
// The trade-off is that a parenthetical spanning two lines would be reported —
// this document has none, its narrative entries being one long line each.
describe('BACKLOG.md parenthesis balance', () => {
    it('every prose line closes the parentheses it opens, in order', () => {
        const offenders = [];
        let checked = 0;

        lines.forEach((line, index) => {
            if (fencedLines.has(index)) {
                return;
            }

            const prose = stripInlineCode(line);
            if (!prose.includes('(') && !prose.includes(')')) {
                return;
            }
            checked += 1;

            // Depth, not just totals: `)a(` balances by count and is still wrong.
            let depth = 0;
            let closedTooEarly = false;
            for (const char of prose) {
                if (char === '(') {
                    depth += 1;
                } else if (char === ')') {
                    depth -= 1;
                    if (depth < 0) {
                        closedTooEarly = true;
                        break;
                    }
                }
            }

            if (closedTooEarly) {
                offenders.push(`  line ${index + 1}: a ')' closes a parenthetical that was never opened`);
            } else if (depth !== 0) {
                offenders.push(`  line ${index + 1}: ${depth} parenthetical(s) left open`);
            }
        });

        expect(checked).toBeGreaterThan(0);

        if (offenders.length > 0) {
            throw new Error(
                `Unbalanced parentheses in BACKLOG.md prose (inline code and fenced blocks excluded):\n${offenders.join('\n')}`
            );
        }
    });
});
