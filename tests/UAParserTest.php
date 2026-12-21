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
                foreach ($case['expect'] as $field => $expected) {
                    self::assertSame(
                        $expected,
                        $result[$field],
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
                'browser' => ['name' => 'Edge', 'version' => '130.0.2849.46', 'major' => '130', 'type' => null],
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
                'ua' => '',
                'browser' => ['name' => null, 'version' => null, 'major' => null, 'type' => null],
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
        self::assertSame(['name' => 'Custom', 'version' => '0', 'major' => '0', 'type' => null], $parser->getBrowser());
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

    public function testExtensions(): void
    {
        $names = [
            'cli' => 'CLIs', 'crawler' => 'Crawlers', 'email' => 'Emails',
            'extra-devices' => 'ExtraDevices', 'fetcher' => 'Fetchers', 'inapp' => 'InApps',
            'library' => 'Libraries', 'mediaplayer' => 'MediaPlayers', 'vehicle' => 'Vehicles',
        ];
        $cases = json_decode(file_get_contents(__DIR__ . '/data/extension-test.json'), true, 512, JSON_THROW_ON_ERROR);
        foreach ($cases as $case) {
            $parser = new UAParser($case['ua'], $names[$case['group']]);
            $result = array_key_exists('vendor', $case['expect']) ? $parser->getDevice() : $parser->getBrowser();
            foreach ($case['expect'] as $key => $value) {
                self::assertSame($value, $result[$key], $case['desc'] . ' ' . $key);
            }
        }
    }

    public function testHints(): void
    {
        $cases = json_decode(file_get_contents(__DIR__ . '/data/hints-test.json'), true, 512, JSON_THROW_ON_ERROR);
        foreach ($cases as $case) {
            self::assertSame($case['expect']['browser'], UAParser::fromHeaders($case['headers'])->getBrowser(), $case['desc']);
        }
    }

    public function testRequestIsolation(): void
    {
        $parser = new UAParser('Chrome/110.0.0.0');
        $withHints = $parser->withClientHints([
            'Sec-CH-UA-Platform' => '"Windows"',
            'Sec-CH-UA-Platform-Version' => '"15.0.0"',
            'HTTP_SEC_CH_UA_ARCH' => '"x86"',
            'HTTP_SEC_CH_UA_BITNESS' => '"64"',
            'Sec-CH-UA-Full-Version-List' => '"Chromium";v="110.1", "Google Chrome";v="110.2"',
        ]);
        self::assertSame('11', $withHints->getOS()['version']);
        self::assertSame('amd64', $withHints->getCPU()['architecture']);
        self::assertSame('110.2', $withHints->getBrowser()['version']);
        self::assertSame('110.1', $withHints->getEngine()['version']);
        self::assertNull($parser->getOS()['name']);
        self::assertNull($withHints->setUA('Firefox/122')->getOS()['name']);
        $phone = UAParser::fromHeaders([
            'Sec-CH-UA-Mobile' => '?1',
            'Sec-CH-UA-Model' => '"Pixel 8"',
            'Sec-CH-UA-Form-Factors' => '"Unknown", "Mobile"',
        ]);
        self::assertSame(['vendor' => 'Google', 'model' => 'Pixel 8', 'type' => 'mobile'], $phone->getDevice());
    }

    public function testBots(): void
    {
        $parser = new UAParser('GPTBot/1.0', 'Bots');
        self::assertTrue($parser->isBot());
        self::assertTrue($parser->isAICrawler());
        self::assertFalse($parser->isAIAssistant());
        self::assertSame('crawler', $parser->getBrowser()['type']);
        self::assertTrue($parser->setUA('ChatGPT-User/1.0')->isAIAssistant());
        self::assertFalse($parser->setUA('Firefox/130')->isBot());
    }
}
