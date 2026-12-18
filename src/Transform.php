<?php

declare(strict_types=1);

namespace Extead\UAParser;

/** Named operations referenced by the generated rules. */
enum Transform
{
    case Lower;
    case Trim;
    case Map;
    case Test;
    case Email;
    case WhatsApp;

    public function __invoke(?string $value, array $map = []): ?string
    {
        if ($value === null) {
            return null;
        }
        return match ($this) {
            self::Lower => strtolower($value),
            self::Trim => ltrim($value),
            self::Map => self::lookup($value, $map),
            self::Test => preg_match($map['test'], $value) ? $map['ifTrue'] : $map['ifFalse'],
            self::WhatsApp => $value === 'A' ? 'Android' : 'iOS',
            self::Email => match ($value) {
                'YahooMobile', 'YahooMail' => 'Yahoo Mail',
                'K-9', 'K-9 Mail' => 'K-9 Mail',
                'Zdesktop', 'zdesktop' => 'Zimbra',
                default => $value,
            },
        };
    }

    public static function lookup(string $value, array $map): ?string
    {
        foreach ($map as $key => $aliases) {
            if ($key === '*') {
                continue;
            }
            foreach ((array) $aliases as $alias) {
                if (strcasecmp($value, $alias) === 0) {
                    return $key === '?' ? null : (string) $key;
                }
            }
        }
        return array_key_exists('*', $map) ? $map['*'] : $value;
    }
}
