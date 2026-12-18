<?php

declare(strict_types=1);

namespace Extead\UAParser;

/** HTTP Client Hints for a single request. */
final readonly class ClientHints
{
    private array $values;
    private array $brands;
    private bool $mobile;

    public function __construct(array $headers)
    {
        $values = [];
        foreach ($headers as $name => $value) {
            $key = strtolower(str_replace('_', '-', (string) $name));
            $key = preg_replace('/^http-/', '', $key);
            if (is_string($value) && str_starts_with($key, 'sec-ch-ua')) {
                $values[$key] = trim(substr($value, 0, Rules::MAX_LENGTH));
            }
        }
        $this->values = $values;
        $this->mobile = $this->value('mobile') === '?1';
        $list = ($values['sec-ch-ua-full-version-list'] ?? '') ?: ($values['sec-ch-ua'] ?? '');
        preg_match_all('/"([^"]+)"\s*;\s*v="([^"]*)"/', $list, $matches, PREG_SET_ORDER);
        $this->brands = $matches;
    }

    private function value(string $key): ?string
    {
        $raw = $this->values['sec-ch-ua-' . $key] ?? '';
        return $raw === '' ? null : trim($raw, '"');
    }

    public function browser(array $browser): array
    {
        $previous = null;
        foreach ($this->brands as [, $brand, $version]) {
            if (preg_match('/not.a.brand/i', $brand)) {
                continue;
            }
            if ($previous !== null
                && !(str_contains($previous, 'Chrom') && $brand !== 'Chromium')
                && !($previous === 'Edge' && str_contains($brand, 'WebView2'))) {
                continue;
            }
            $previous = Transform::lookup($brand, Rules::BRANDS);
            if ($browser['name'] && !str_contains($browser['name'], 'Chrom') && str_contains($previous, 'Chrom')) {
                continue;
            }
            $browser['name'] = $previous === 'Chrome' && $this->mobile ? 'Mobile Chrome' : $previous;
            $browser['version'] = $version;
        }
        return $browser;
    }

    public function engine(array $engine): array
    {
        foreach ($this->brands as [, $brand, $version]) {
            if ($brand === 'Chromium') {
                $engine['version'] = $version;
            }
        }
        return $engine;
    }

    public function cpu(array $cpu, Mapper $mapper): array
    {
        $arch = $this->value('arch');
        if (!$arch) {
            return $cpu;
        }
        return $mapper->parse('cpu', $arch . ($this->value('bitness') === '64' ? '64;' : ';'), $cpu);
    }

    public function device(array $device, Mapper $mapper): array
    {
        if ($this->mobile) {
            $device['type'] = 'mobile';
        }
        if ($model = $this->value('model')) {
            $device['model'] = $model;
            if (!$device['type'] || !$device['vendor']) {
                $details = $mapper->parse('device', "droid 9; $model)");
                $device['type'] ??= $details['type'] ?? null;
                $device['vendor'] ??= $details['vendor'] ?? null;
            }
        }
        if ($factors = $this->value('form-factors')) {
            foreach (explode(',', $factors) as $factor) {
                $device['type'] = Transform::lookup(trim($factor, ' "'), Rules::FORM_FACTORS);
                if ($device['type']) {
                    break;
                }
            }
        }
        return $device;
    }

    public function os(array $os): array
    {
        if ($platform = $this->value('platform')) {
            $version = $this->value('platform-version');
            if ($platform === 'Windows') {
                $version = (int) $version >= 13 ? '11' : '10';
            }
            $os = ['name' => $platform, 'version' => $version];
        }
        if ($os['name'] === 'Windows' && $this->value('model') === 'Xbox') {
            return ['name' => 'Xbox', 'version' => null];
        }
        return $os;
    }
}
