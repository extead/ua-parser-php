<?php

use Extead\UAParser\UAParser;
use PHPUnit\Framework\TestCase;

final class UAParserTest extends TestCase
{
    public function testUpstreamFixtures(): void
    {
        $parser = new UAParser();
        foreach (['browser', 'engine', 'os', 'device', 'cpu'] as $category) {
            $cases = json_decode(file_get_contents(__DIR__ . "/data/$category-test.json"), true, 512, JSON_THROW_ON_ERROR);
            self::assertNotEmpty($cases);
            foreach ($cases as $index => $case) {
                $result = $parser->setUA($case['ua'])->getResult()[$category];
                foreach ($result as $field => $actual) {
                    $expected = $case['expect'][$field] ?? null;
                    self::assertSame(
                        $expected === 'undefined' ? null : $expected,
                        $actual,
                        "$category #$index $field: " . $case['ua']
                    );
                }
            }
        }
    }

    public function testEdgeFromHeader(): void
    {
        $server = $_SERVER;
        try {
            $ua = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 '
                . '(KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.2849.46';
            $_SERVER['HTTP_USER_AGENT'] = $ua;
            self::assertSame([
                'ua' => $ua,
                'browser' => ['name' => 'Edge', 'version' => '130.0.2849.46', 'major' => '130'],
                'engine' => ['name' => 'Blink', 'version' => '130.0.0.0'],
                'os' => ['name' => 'Windows', 'version' => '10'],
                'device' => ['vendor' => null, 'model' => null, 'type' => null],
                'cpu' => ['architecture' => 'amd64'],
            ], (new UAParser())->getResult());
            self::assertNull((new UAParser(''))->getOS()['name']);
        } finally {
            $_SERVER = $server;
        }
    }

    public function testNoHeader(): void
    {
        $server = $_SERVER;
        try {
            unset($_SERVER['HTTP_USER_AGENT']);
            self::assertSame([
                'ua' => null,
                'browser' => ['name' => null, 'version' => null, 'major' => null],
                'engine' => ['name' => null, 'version' => null],
                'os' => ['name' => null, 'version' => null],
                'device' => ['vendor' => null, 'model' => null, 'type' => null],
                'cpu' => ['architecture' => null],
            ], (new UAParser())->getResult());
        } finally {
            $_SERVER = $server;
        }
    }

    public function testExtensionsTakePrecedenceAndStayLocal(): void
    {
        $extensions = ['browser' => [['~Firefox/(\\d+)~'], ['version', ['name', 'Custom']]]];
        $ua = 'Firefox/0';
        $parser = new UAParser($ua, $extensions);
        self::assertSame(['name' => 'Custom', 'version' => '0', 'major' => '0'], $parser->getBrowser());
        self::assertSame('Chrome', $parser->setUA('Chrome/121')->getBrowser()['name']);
        self::assertSame('Firefox', (new UAParser($ua))->getBrowser()['name']);
    }

    public function testLengthLimit(): void
    {
        $prefix = str_repeat('x', 500);
        $ua = '  ' . $prefix . ' Firefox/120';
        $parser = new UAParser($ua);
        self::assertSame($prefix, $parser->getUA());
        self::assertNull($parser->setUA($ua)->getBrowser()['name']);
    }
}
