<?php

declare(strict_types=1);

namespace Extead\UAParser;

final class Browser
{
    public const EMPTY_RESULT = ['name' => null, 'version' => null, 'major' => null, 'type' => null];

    // Match complete, unambiguous UA layouts only. In particular, an unrestricted
    // platform, model or suffix can contain a higher-priority browser or app token.
    // Branch reset keeps version and major in captures 1 and 2 for every family.
    private const VERSION = '(([0-9]+)(?:\.[0-9]+)*)';
    private const WINDOWS = 'Windows NT [0-9.]+(?:; Win64; x64|; WOW64)?';
    private const MAC = 'Macintosh; Intel Mac OS X [0-9_\.]+';
    private const LINUX = 'X11; (?:Ubuntu; )?Linux (?:x86_64|i686|aarch64)';
    private const ANDROID = 'Linux; Android [0-9.]+(?:; (?:K|Pixel [0-9]+[a-z]?(?: Pro)?|SM-[A-Z][0-9]+[A-Z]{0,3}|[A-Z]{0,3}[0-9]+[A-Z]{0,3}))?';
    private const IOS = '(?:iPhone; CPU iPhone|iPad; CPU) OS [0-9_]+ like Mac OS X';
    private const WEBKIT = '\) AppleWebKit/[0-9.]+ \(KHTML, like Gecko\) ';
    private const CHROME = 'Chrome/[0-9.]+';
    private const SAFARI = ' Safari/[0-9.]+';
    private const MOBILE = ' Mobile/[0-9]+[A-Z][0-9]+';
    private const STANDARD = '~\AMozilla/5\.0 \((?|'
        . '(?:' . self::WINDOWS . '|' . self::MAC . '|' . self::LINUX . '|' . self::ANDROID . ')'
        . self::WEBKIT . '(?|'
            . 'Chrome/' . self::VERSION . '(?: Mobile(*MARK:Mobile Chrome)|(*MARK:Chrome))' . self::SAFARI
            . '|' . self::CHROME . '(?: Mobile)?' . self::SAFARI . ' Edg(?:A)?/' . self::VERSION . '(*MARK:Edge)'
            . '|' . self::CHROME . ' YaBrowser/' . self::VERSION . '(?: Mobile)?' . self::SAFARI . '(*MARK:Yandex)'
            . '|SamsungBrowser/' . self::VERSION . ' ' . self::CHROME . '(?: Mobile)?' . self::SAFARI . '(*MARK:Samsung Internet)'
            . '|' . self::CHROME . self::SAFARI . ' OPR/' . self::VERSION . '(*MARK:Opera)'
        . ')'
        . '|' . self::MAC . self::WEBKIT . 'Version/' . self::VERSION . self::SAFARI . '(*MARK:Safari)'
        . '|' . self::IOS . self::WEBKIT . '(?:Version/(*MARK:Mobile Safari)|CriOS/(*MARK:Mobile Chrome)|FxiOS/(*MARK:Mobile Firefox))'
            . self::VERSION . self::MOBILE . self::SAFARI
        . '|(?:' . self::WINDOWS . '|' . self::LINUX . '|Macintosh; Intel Mac OS X [0-9.]+); rv:[0-9.]+\) Gecko/[0-9]+ Firefox/'
            . self::VERSION . '(*MARK:Firefox)'
        . ')\z~';

    public static function standard(string $ua): ?array
    {
        if (!\preg_match(self::STANDARD, $ua, $match)) {
            return null;
        }
        return ['name' => $match['MARK'], 'version' => $match[1], 'major' => $match[2], 'type' => null];
    }
}
