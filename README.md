# ua-parser-php 2.x

A PHP 8.2+ port of the server-side parsing rules from
[UAParser.js 2.0.11](https://github.com/faisalman/ua-parser-js/tree/2.0.11).
It parses User-Agent strings and HTTP Client Hints and includes optional
rules for bots, email clients, vehicles and other clients. No Node.js
runtime or network access is required to parse requests.

The 2.x package is licensed under [AGPL-3.0-or-later](LICENSE).
[NOTICE](NOTICE) includes attribution and the MIT terms for earlier code.
The separate 1.x branch follows the MIT upstream releases
and is available under GPL-2.0-only OR MIT. Keep all 2.x-derived code,
data and tests on this branch.

## Benchmarks

The [benchmark suite](https://github.com/extead/ua-parser-php-benchmarks#readme)
compares PHP parsers on 1,534 distinct User-Agent strings. The first chart
measures browser and major version detection. The second adds OS and device
model detection. Both show median time per User-Agent. Lower is faster.

[![Browser-only and full parsing time per User-Agent across PHP parsers](https://raw.githubusercontent.com/extead/ua-parser-php-benchmarks/main/comparison.svg)](https://github.com/extead/ua-parser-php-benchmarks#readme)

## Installation

For a tagged 2.x release, use `composer require extead/ua-parser-php:^2.0`.
For a local checkout, run `composer install` at the repository root.

## Parsing requests

```php
<?php

require 'vendor/autoload.php';

use Extead\UAParser\UAParser;

$parser = new UAParser(
    'Mozilla/5.0 (Windows NT 10.0; Win64; x64) '
    . 'AppleWebKit/537.36 (KHTML, like Gecko) '
    . 'Chrome/130.0.0.0 Safari/537.36'
);

$result = $parser->getResult();
echo $result['browser']['name'];    // Chrome
echo $result['browser']['version']; // 130.0.0.0
echo $result['os']['name'];         // Windows
```

To parse headers including Client Hints:

```php
<?php

require 'vendor/autoload.php';

use Extead\UAParser\UAParser;

$parser = UAParser::fromHeaders([
    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 '
        . '(KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36',
    'Sec-CH-UA-Platform' => '"Windows"',
    'Sec-CH-UA-Platform-Version' => '"15.0.0"',
]);

$result = $parser->getResult();
echo $result['os']['version']; // 11
```

Pass `$_SERVER` or an array of string-valued HTTP headers to `fromHeaders()`.
For UA-only parsing use `new UAParser($ua)`. With no arguments the constructor
uses `$_SERVER['HTTP_USER_AGENT']` or an empty string. The parser removes
leading whitespace and limits the UA to 500 bytes.

`getResult()` returns an array with `ua`, `browser`, `engine`, `os`, `device`
and `cpu`. Individual getters such as `getDevice()` return the same data.
Missing fields are null. `withClientHints($headers)` returns a copy with
hints applied. Reusing a parser through `setUA($ua)` clears the old hints.

## Bots and extensions

```php
$parser = new UAParser('GPTBot/1.0', 'Bots');
$parser->getBrowser()['type']; // crawler
$parser->isBot();              // true
$parser->isAICrawler();        // true
$parser->isAIAssistant();      // false
```

The three boolean helpers inspect the UA independently of enabled extensions.
Use `Bots` to include CLIs, Fetchers, Crawlers and Libraries in normal results.
Other named extensions are `Emails`, `InApps`, `MediaPlayers`, `ExtraDevices`
and `Vehicles`. Call `useExtension('Emails')` to add another group. Later
groups take priority. Client-supplied headers cannot verify a bot's identity.

Custom extensions accept pairs of PCRE pattern lists and capture mappings.
Only load rules from trusted code.

```php
<?php

require 'vendor/autoload.php';

use Extead\UAParser\UAParser;

$parser = new UAParser('ExampleApp/1.2');
$parser->useExtension([
    'browser' => [
        ['~ExampleApp/([0-9.]+)~'],
        ['version', ['name', 'Example App']],
    ],
]);

echo $parser->getBrowser()['name'];    // Example App
echo $parser->getBrowser()['version']; // 1.2
```

## Migrating from 1.x

The parser is final and typed. Pass extensions as the second constructor
argument. Use closures or callable arrays for custom callbacks. Strings in
two-element mappings are literal values. The old internal Util class and
legacy property constants were removed. Browser results now include
`type`. Names can change, for example to Mobile Chrome, macOS or Chrome OS.
Browser-only JavaScript feature checks that need navigator or the DOM are
outside the scope of the PHP parser.

## Development

```sh
docker run --rm -v "$PWD:/app" -w /app composer:2 install
docker run --rm -v "$PWD:/app" -w /app composer:2 test
```

The rule generator and weekly update workflow live in the separate
`ua-parser-php-tools` repository. Use its matching `2.x` branch.
[upstream.json](upstream.json) pins the upstream version, license and
source hashes. The generated files are committed here. Only PHP and
Composer are needed to run the test suite.

## Browser-only detection

Use `UAParser::parseBrowser($ua)` for a single string without Client Hints
or extensions. It returns the same four fields as `(new UAParser($ua))->getBrowser()`.
Both APIs recognize a limited set of complete standard layouts in one
PCRE match. All other inputs follow the upstream rule order. The importer
generates `src/BrowserMatcher.php` alongside `src/Rules.php`. On 64-bit PHP, the generated matcher
splits the UA into ASCII words, looks up precomputed masks for common words
and scans unfamiliar words with an Aho-Corasick automaton. Each bit selects
a group of candidate expressions. PCRE checks candidates in the original
order and returns captures from the first match. On 32-bit PHP, or with
custom browser rules, the parser uses the ordered mapper. No UA strings
are cached.

## Full parser performance

On 64-bit PHP, `getResult()` shares one candidate mask across device, OS,
engine and CPU rules. Bot detection can reuse it for the same input.
`setUA()` clears the mask. Custom rules keep their original precedence.
For certain complete standard layouts without extensions or Client Hints,
the parser derives hardware fields directly after validating the browser
layout. The OS and engine still use their regular rules.
