<?php

declare(strict_types=1);

namespace Extead\UAParser;

final class UAParser
{
    public const LIBVERSION = Rules::VERSION;

    private string $ua;
    private ?int $mask = null;
    private Mapper $mapper;
    private ?ClientHints $hints = null;

    public function __construct(?string $uastring = null, string|array $extensions = [])
    {
        $this->mapper = new Mapper();
        $this->useExtension($extensions);
        $this->setUA($uastring ?? $_SERVER['HTTP_USER_AGENT'] ?? '');
    }

    /** Accept HTTP header names or PHP's HTTP_* server keys. */
    public static function fromHeaders(array $headers, string|array $extensions = []): self
    {
        $headers = array_change_key_case($headers);
        $ua = $headers['user-agent'] ?? $headers['http_user_agent'] ?? '';
        return (new self($ua, $extensions))->withClientHints($headers);
    }

    public function withClientHints(array $headers): self
    {
        $copy = clone $this;
        $copy->mapper = clone $this->mapper;
        $copy->hints = new ClientHints($headers);
        return $copy;
    }

    public function useExtension(string|array $extension): self
    {
        $this->mapper->extend($extension);
        return $this;
    }

    public function setUA(string $ua): self
    {
        $this->hints = null;
        $this->mask = null;
        $this->ua = substr(ltrim($ua), 0, Rules::MAX_LENGTH);
        return $this;
    }

    public function getUA(): string
    {
        return $this->ua;
    }

    public static function parseBrowser(string $ua): array
    {
        $ua = \substr(\ltrim($ua), 0, Rules::MAX_LENGTH);
        return Browser::standard($ua) ?? self::withMajor(Mapper::browser($ua, Browser::EMPTY_RESULT));
    }

    public function getBrowser(): array
    {
        if (!$this->mapper->hasBrowserExtensions() && $this->hints === null) {
            return self::parseBrowser($this->ua);
        }
        $browser = $this->mapper->parse('browser', $this->ua, Browser::EMPTY_RESULT, $this->mask);
        return self::withMajor($this->hints?->browser($browser) ?? $browser);
    }

    private static function withMajor(array $browser): array
    {
        $version = $browser['version'];
        if ($version !== null) {
            $major = \explode('.', $version, 2)[0];
            $browser['major'] = \preg_replace('/[^0-9]/', '', $major);
        }
        return $browser;
    }

    private function candidates(): int
    {
        return $this->mask ??= PHP_INT_SIZE < 8 ? -1 : PlatformMatcher::candidates($this->ua);
    }

    public function getCPU(): array
    {
        $cpu = $this->mapper->parse('cpu', $this->ua, ['architecture' => null], $this->mask);
        return $this->hints?->cpu($cpu, $this->mapper) ?? $cpu;
    }

    public function getDevice(): array
    {
        $device = $this->mapper->parse('device', $this->ua, ['vendor' => null, 'model' => null, 'type' => null], $this->candidates());
        return $this->hints?->device($device, $this->mapper) ?? $device;
    }

    public function getEngine(): array
    {
        $engine = $this->mapper->parse('engine', $this->ua, ['name' => null, 'version' => null], $this->mask);
        return $this->hints?->engine($engine) ?? $engine;
    }

    public function getOS(): array
    {
        $os = $this->mapper->parse('os', $this->ua, ['name' => null, 'version' => null], $this->mask);
        // Newer Safari releases can freeze the iOS token at 18.x.
        if ($os['name'] === 'iOS' && preg_match('/^1[89]\D/', $os['version'] ?? '')
            && preg_match('~\) Version/(\d+[\d.]*)~', $this->ua, $match) && (int) $match[1] >= 26) {
            $os['version'] = $match[1];
        }
        return $this->hints?->os($os) ?? $os;
    }

    // Only called after Browser::standard has validated the entire string.
    // Model-bearing Android UAs can match vendor rules anywhere in the model.
    private function standardHardware(): ?array
    {
        $ua = $this->ua;
        if (str_starts_with($ua, 'Mozilla/5.0 (Windows NT ')) {
            $cpu = str_contains($ua, 'Win64') || str_contains($ua, 'WOW64') ? 'amd64' : null;
            $type = str_contains($ua, ' Mobile Safari/') ? 'mobile' : null;
            return [['vendor' => null, 'model' => null, 'type' => $type], ['architecture' => $cpu]];
        }
        $device = match (true) {
            str_starts_with($ua, 'Mozilla/5.0 (Macintosh;') => ['vendor' => 'Apple', 'model' => 'Macintosh', 'type' => null],
            str_starts_with($ua, 'Mozilla/5.0 (iPhone;') => ['vendor' => 'Apple', 'model' => 'iPhone', 'type' => 'mobile'],
            str_starts_with($ua, 'Mozilla/5.0 (iPad;') => ['vendor' => 'Apple', 'model' => 'iPad', 'type' => 'tablet'],
            str_contains($ua, '; K)') && str_contains($ua, ' Mobile Safari/')
                => ['vendor' => null, 'model' => 'K', 'type' => 'mobile'],
            default => null,
        };
        return $device === null ? null : [$device, ['architecture' => null]];
    }

    public function getResult(): array
    {
        if ($this->hints === null && !$this->mapper->hasExtensions()) {
            $browser = Browser::standard($this->ua);
            $hardware = $browser === null ? null : $this->standardHardware();
            $browser ??= self::withMajor(Mapper::browser($this->ua, Browser::EMPTY_RESULT));
        }
        if (!isset($hardware)) {
            $this->candidates();
        }
        return [
            'ua' => $this->ua,
            'browser' => $browser ?? $this->getBrowser(),
            'engine' => $this->getEngine(),
            'os' => $this->getOS(),
            'device' => $hardware[0] ?? $this->getDevice(),
            'cpu' => $hardware[1] ?? $this->getCPU(),
        ];
    }

    public function isBot(): bool
    {
        $type = Mapper::botBrowser($this->ua, Mapper::BOT_GROUPS, Browser::EMPTY_RESULT, $this->candidates())['type'];
        return in_array($type, ['cli', 'crawler', 'fetcher', 'library'], true);
    }

    public function isAICrawler(): bool
    {
        $name = Mapper::botBrowser($this->ua, ['Crawlers'], Browser::EMPTY_RESULT, $this->candidates())['name'];
        return in_array(strtolower($name ?? ''), Rules::AI_CRAWLERS, true);
    }

    public function isAIAssistant(): bool
    {
        $name = Mapper::botBrowser($this->ua, ['Fetchers'], Browser::EMPTY_RESULT, $this->candidates())['name'];
        return in_array(strtolower($name ?? ''), Rules::AI_ASSISTANTS, true);
    }
}
