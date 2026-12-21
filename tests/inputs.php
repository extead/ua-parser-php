<?php

declare(strict_types=1);

namespace Extead\UAParser\Tests;

function workloads(): array
{
    $mixed = [];
    foreach (['browser', 'cpu', 'device', 'engine', 'os'] as $group) {
        $file = __DIR__ . "/data/$group-test.json";
        foreach (json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR) as $case) {
            $mixed[$case['ua']] = true;
        }
    }

    $modern = [];
    for ($i = 0; $i < 200; ++$i) {
        $win = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)';
        $android = 'Mozilla/5.0 (Linux; Android 10; K)';
        $mac = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)';
        $ios = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X)';
        $webkit = ' AppleWebKit/537.36 (KHTML, like Gecko)';
        $safari = ' AppleWebKit/605.1.15 (KHTML, like Gecko)';
        $v = 120 + $i % 20;
        $chrome = "$webkit Chrome/$v.0.7000.$i";
        $modern[] = "$win$chrome Safari/537.36";
        $modern[] = "$android$chrome Mobile Safari/537.36";
        $modern[] = "$win$chrome Safari/537.36 Edg/$v.0.3100.$i";
        $modern[] = "$mac$safari Version/18.5.$i Safari/605.1.15";
        $modern[] = "$ios$safari Version/18.5.$i Mobile/15E148 Safari/604.1";
        $modern[] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:$v.0) Gecko/20100101 Firefox/$v.0.$i";
        $modern[] = "$android$webkit SamsungBrowser/28.0.$i Chrome/$v.0.0.0 Mobile Safari/537.36";
        $modern[] = "$android$chrome YaBrowser/25.1.0.$i Mobile Safari/537.36";
    }

    return ['modern' => $modern, 'mixed' => array_keys($mixed)];
}
