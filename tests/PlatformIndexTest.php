<?php

declare(strict_types=1);

use Extead\UAParser\Rules;
use Extead\UAParser\UAParser;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/inputs.php';

final class PlatformIndexTest extends TestCase
{
    private static function inputs(): iterable
    {
        foreach (Extead\UAParser\Tests\workloads() as $inputs) {
            yield from $inputs;
        }
        $cases = json_decode(file_get_contents(__DIR__ . '/data/extension-test.json'), true, flags: JSON_THROW_ON_ERROR);
        yield from array_column($cases, 'ua');
        yield from ['x868k)', 'i686', 'w3m/0.5.3', 'Win64', '', 'SAMSUNG-SM-A500', 'ChatGPT-User/1.0 GPTBot/1'];
        $webkit = ' AppleWebKit/537.36 (KHTML, like Gecko)';
        foreach (['Windows NT 6.1; WOW64', 'Windows NT 10.0', 'Linux; Android 14; Pixel 8 Pro',
            'Linux; Android 10; K', 'Macintosh; Intel Mac OS X 10_15_7', 'X11; Linux aarch64'] as $os) {
            foreach (['', ' Mobile'] as $mobile) {
                yield "Mozilla/5.0 ($os)$webkit Chrome/27.0$mobile Safari/537.36";
            }
        }
        foreach (['iPad; CPU', 'iPhone; CPU iPhone'] as $os) {
            yield "Mozilla/5.0 ($os OS 18_5 like Mac OS X)$webkit Version/26.0 Mobile/15E148 Safari/604.1";
        }
    }

    public function testFullResultAndIndividualMethodsAgreeWithOrderedRules(): void
    {
        // Empty extensions force sequential matching without changing the rules.
        $ordered = new UAParser('', array_fill_keys(array_keys(Rules::DEFAULTS), []));
        $parser = new UAParser('');
        foreach (self::inputs() as $ua) {
            $expected = $ordered->setUA($ua)->getResult();
            self::assertSame($expected, $parser->setUA($ua)->getResult(), $ua);
            $parser->setUA($ua);
            self::assertSame($expected['cpu'], $parser->getCPU(), $ua);
            self::assertSame($expected['device'], $parser->getDevice(), $ua);
            self::assertSame($expected, $parser->getResult(), $ua);
        }
    }

    public function testBotPriorityAndPredicates(): void
    {
        $parser = new UAParser('');
        foreach (['Bots' => 'isBot', 'Crawlers' => 'isAICrawler', 'Fetchers' => 'isAIAssistant'] as $group => $method) {
            $ordered = (new UAParser('', ['browser' => []]))->useExtension($group);
            $indexed = new UAParser('', $group);
            foreach (self::inputs() as $ua) {
                $browser = $ordered->setUA($ua)->getBrowser();
                self::assertSame($browser, $indexed->setUA($ua)->getBrowser(), $ua);
                $name = strtolower($browser['name'] ?? '');
                $expected = match ($group) {
                    'Bots' => in_array($browser['type'], ['cli', 'crawler', 'fetcher', 'library'], true),
                    'Crawlers' => in_array($name, Rules::AI_CRAWLERS, true),
                    'Fetchers' => in_array($name, Rules::AI_ASSISTANTS, true),
                };
                self::assertSame($expected, $parser->setUA($ua)->$method(), $ua);
            }
        }
    }

    public function testCustomRulesAndHintsTakePriority(): void
    {
        $custom = ['browser' => [['~(GPTBot)~'], [['name', 'Local']]]];
        $parser = (new UAParser('GPTBot/1', 'Bots'))->useExtension($custom);
        self::assertSame('Local', $parser->getBrowser()['name']);
        self::assertSame('cli', $parser->setUA('curl/8')->getBrowser()['type']);
        $ua = Extead\UAParser\Tests\workloads()['modern'][0];
        $parser = new UAParser($ua, ['cpu' => [['~(Win64)~'], [['architecture', 'custom']]]]);
        self::assertSame('custom', $parser->getResult()['cpu']['architecture']);
        $parser = new UAParser($ua);
        $parser->getDevice();
        $phone = $parser->withClientHints(['Sec-CH-UA-Model' => '"Pixel 8"', 'Sec-CH-UA-Mobile' => '?1']);
        self::assertSame('Google', $phone->getResult()['device']['vendor']);
        self::assertNull($parser->getResult()['device']['vendor']);
    }
}
