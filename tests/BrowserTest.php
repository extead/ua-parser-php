<?php

declare(strict_types=1);

use Extead\UAParser\UAParser;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/inputs.php';

final class BrowserTest extends TestCase
{
    public function testFastPathsAgreeWithOrderedRules(): void
    {
        // An empty browser extension selects the general mapper without adding rules.
        $ordered = new UAParser('', ['browser' => []]);
        $parser = new UAParser('');
        foreach (Extead\UAParser\Tests\workloads() as $inputs) {
            foreach ($inputs as $ua) {
                $expected = $ordered->setUA($ua)->getBrowser();
                self::assertSame($expected, UAParser::parseBrowser($ua), $ua);
                self::assertSame($expected, $parser->setUA($ua)->getBrowser(), $ua);
            }
        }
    }

    public function testAmbiguousAndModifiedInputs(): void
    {
        $parser = new UAParser('', ['browser' => []]);
        $chrome = 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) '
            . 'Chrome/121.0.0.0 Mobile Safari/537.36';
        $ios = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 '
            . '(KHTML, like Gecko) %s/138.1 Mobile/15E148 Safari/604.1';
        foreach ([
            '', '  ' . $chrome, strtoupper($chrome), sprintf($ios, 'CriOS'), sprintf($ios, 'FxiOS'),
            str_replace(' K)', ' K; wv)', $chrome), str_replace(' K)', ' Brave/1.4)', $chrome),
            $chrome . ' EdgA/133.1', $chrome . ' OPR/50.0', $chrome . ' Vivaldi/6.1',
            $chrome . ' [FBAN/FBIOS;FBAV/11.1;]', $chrome . ' Instagram 121.0',
            $chrome . str_repeat(' ', 500) . ' Edg/80', $chrome . "\nTwitterAndroid",
            'Chrome/111.1 Iron Safari/537.36', 'Chrome/11 360SE', 'Firefox/0a.5',
            'HiBrowser/3.0', 'LG Browser/4.1', 'QuteBrowser/3.0', 'Whale/2.1 NAVER',
        ] as $ua) {
            self::assertSame($parser->setUA($ua)->getBrowser(), UAParser::parseBrowser($ua), $ua);
        }
    }

    public function testExtensionsAndHintsOverrideStandardLayouts(): void
    {
        $ua = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 '
            . '(KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';
        $parser = new UAParser($ua);
        self::assertSame('Chrome', $parser->getBrowser()['name']);
        $hinted = $parser->withClientHints(['Sec-CH-UA' => '"Microsoft Edge";v="131"']);
        self::assertSame('Edge', $hinted->getBrowser()['name']);
        $parser->useExtension(['browser' => [['~Chrome/~'], [['name', 'Custom']]]]);
        self::assertSame('Custom', $parser->getBrowser()['name']);
        self::assertSame('Chrome', UAParser::parseBrowser($ua)['name']);
    }
}
