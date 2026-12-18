<?php

declare(strict_types=1);

namespace Extead\UAParser;

use InvalidArgumentException;

final class Mapper
{
    public const BOT_GROUPS = ['CLIs', 'Fetchers', 'Crawlers', 'Libraries'];

    private array $rules = [];
    private array $browserGroups = [];

    public function extend(string|array $extension): void
    {
        if ($extension === 'Bots') {
            foreach (array_reverse(self::BOT_GROUPS) as $name) {
                $this->extend($name);
            }
            return;
        }
        if (is_string($extension)) {
            if (!isset($this->rules['browser']) && in_array($extension, self::BOT_GROUPS, true)) {
                array_unshift($this->browserGroups, $extension);
                $extension = Rules::EXTENSIONS[$extension];
                unset($extension['browser']);
            } else {
                $extension = Rules::EXTENSIONS[$extension] ?? throw new InvalidArgumentException("Unknown extension $extension");
            }
        }
        foreach ($extension as $category => $groups) {
            if (!isset(Rules::DEFAULTS[$category]) || !is_array($groups) || count($groups) % 2 !== 0) {
                throw new InvalidArgumentException("Invalid rules for $category");
            }
            if ($category === 'browser' && $this->browserGroups) {
                // A custom extension precedes all earlier groups.
                $this->rules['browser'] = Rules::DEFAULTS['browser'];
                foreach (array_reverse($this->browserGroups) as $name) {
                    $this->rules['browser'] = array_merge(Rules::EXTENSIONS[$name]['browser'], $this->rules['browser']);
                }
                $this->browserGroups = [];
            }
            $this->rules[$category] = array_merge($groups, $this->rules[$category] ?? Rules::DEFAULTS[$category]);
        }
    }

    public function hasExtensions(): bool
    {
        return $this->rules !== [] || $this->browserGroups !== [];
    }

    public function hasBrowserExtensions(): bool
    {
        return isset($this->rules['browser']) || $this->browserGroups !== [];
    }

    public function parse(string $category, string $ua, array $result = [], ?int $mask = null): array
    {
        if (isset($this->rules[$category])) {
            return self::ordered($this->rules[$category], $ua, $result);
        }
        if ($category === 'browser') {
            if ($this->browserGroups) {
                return self::botBrowser($ua, $this->browserGroups, $result, $mask);
            }
            return self::browser($ua, $result);
        }
        $rules = Rules::DEFAULTS[$category] ?? throw new InvalidArgumentException("Unknown category $category");
        if (PHP_INT_SIZE < 8) {
            return self::ordered($rules, $ua, $result);
        }
        // Small standalone categories cost less than building the whole index.
        $mask ??= $category === 'device' ? PlatformMatcher::candidates($ua) : -1;
        $matches = [];
        $props = PlatformMatcher::$category($ua, $mask, $matches);
        return $props === null ? $result : self::apply($rules[$props], $matches, $result);
    }

    public static function botBrowser(string $ua, array $groups, array $result, ?int $mask): array
    {
        $matches = [];
        foreach ($groups as $name) {
            if (!in_array($name, self::BOT_GROUPS, true)) {
                throw new InvalidArgumentException("Unknown bot group $name");
            }
            $rules = Rules::EXTENSIONS[$name]['browser'];
            if (PHP_INT_SIZE < 8) {
                $hit = self::ordered($rules, $ua, []);
                if ($hit) {
                    return array_replace($result, $hit);
                }
                continue;
            }
            $mask ??= PlatformMatcher::candidates($ua);
            $props = PlatformMatcher::$name($ua, $mask, $matches);
            if ($props !== null) {
                return self::apply($rules[$props], $matches, $result);
            }
        }
        return self::browser($ua, $result);
    }

    private static function ordered(array $rules, string $ua, array $result): array
    {
        for ($i = 0, $size = count($rules); $i < $size; $i += 2) {
            foreach ($rules[$i] as $pattern) {
                if (!preg_match($pattern, $ua, $matches, PREG_UNMATCHED_AS_NULL)) {
                    continue;
                }
                return self::apply($rules[$i + 1], $matches, $result);
            }
        }
        return $result;
    }

    public static function browser(string $ua, array $result): array
    {
        if (PHP_INT_SIZE < 8) {
            return self::ordered(Rules::DEFAULTS['browser'], $ua, $result);
        }
        $matches = [];
        $props = BrowserMatcher::find($ua, $matches);
        return $props === null ? $result : self::apply(Rules::DEFAULTS['browser'][$props], $matches, $result);
    }

    private static function apply(array $properties, array $matches, array $result): array
    {
        foreach ($properties as $index => $property) {
            $value = $matches[$index + 1] ?? null;
            if (is_array($property)) {
                $result[$property[0]] = self::transform($property, $value);
            } else {
                $result[$property] = $value === '' ? null : $value;
            }
        }
        return $result;
    }

    private static function transform(array $property, ?string $value): ?string
    {
        $operation = $property[1];
        // Literal names can also be PHP function names. Only invoke explicit callables.
        $callback = !is_string($operation) && is_callable($operation);
        if (count($property) === 2) {
            return $callback ? $operation($value) : $operation;
        }
        if ($value === null || $value === '') {
            return null;
        }
        if ($callback) {
            return $operation($value, $property[2]);
        }
        $result = preg_replace($operation, $property[2], $value);
        return isset($property[3]) ? $property[3]($result, ...array_slice($property, 4)) : $result;
    }
}
