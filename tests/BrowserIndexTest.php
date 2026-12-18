<?php

declare(strict_types=1);

use Extead\UAParser\BrowserMatcher;
use Extead\UAParser\Rules;
use PHPUnit\Framework\TestCase;

final class BrowserIndexTest extends TestCase
{
    public function testIndexPreservesPriorityAndCaptures(): void
    {
        if (PHP_INT_SIZE < 8) {
            self::markTestSkipped('The 32-bit implementation uses ordered rules directly.');
        }
        $rules = Rules::DEFAULTS['browser'];
        $seen = [];
        foreach (self::inputs() as $ua) {
            $expected = null;
            $captures = [];
            for ($i = 0; $i < count($rules); $i += 2) {
                foreach ($rules[$i] as $pattern) {
                    if (preg_match($pattern, $ua, $captures, PREG_UNMATCHED_AS_NULL)) {
                        $seen[$pattern] = true;
                        $expected = $i + 1;
                        break 2;
                    }
                }
            }
            $matches = [];
            self::assertSame($expected, BrowserMatcher::find($ua, $matches), $ua);
            if ($expected !== null) {
                self::assertSame($captures, $matches, $ua);
            }
        }

        $missing = [];
        for ($i = 0; $i < count($rules); $i += 2) {
            array_push($missing, ...array_diff($rules[$i], array_keys($seen)));
        }
        self::assertSame([], $missing, 'Add examples for uncovered expressions');
    }

    private static function inputs(): Generator
    {
        foreach (['browser', 'cpu', 'device', 'engine', 'os', 'extension'] as $category) {
            $json = file_get_contents(__DIR__ . "/data/$category-test.json");
            foreach (json_decode($json, true, flags: JSON_THROW_ON_ERROR) as $case) {
                $ua = substr(ltrim($case['ua']), 0, Rules::MAX_LENGTH);
                yield $ua;
                if ($category === 'browser') {
                    yield strtolower($ua);
                    yield strtoupper($ua);
                    yield substr('Chromium/1.2 ' . $ua, 0, Rules::MAX_LENGTH);
                    yield substr($ua . ' Edg/99.1', 0, Rules::MAX_LENGTH);
                }
            }
        }
        // Unknown words exercise failure links, embedded markers and suffix matches.
        foreach ([
            '2345Chrome/5.1', 'Chrome/1 360SE', 'W3M/0.5', 'w3MicroMessenger/1',
            'zChrome/7', 'MobileVivaldi/3', 'FennecFirefox/8', 'ChromiumChrome/2',
            'androidEdg/8', 'buildYaBrowser/12', 'Version/1 Safari/3 Instagram/9',
            'fooLG Browser/8', 'QQBrowserLite/4.1', 'QuTeBrowser/3.0', 'WebViewxxEdge/14',
            'baiiduhd/1', 'OPRGX/6', 'WA4A/1.2', 'MQQBrowser/5.2', 'W3M/3 Edg/4',
            " \xFF\x00OpIos/2", str_repeat('a', 494) . 'Edg/11', str_repeat('x ', 250), '',
        ] as $ua) {
            yield $ua;
        }
    }
}
