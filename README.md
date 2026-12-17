# ua-parser-php

Parse a User-Agent string into browser, engine, operating system, device and CPU
information. The library uses the MIT-licensed rules from
[UAParser.js 1.0.42](https://github.com/faisalman/ua-parser-js/tree/1.0.42).
All matching runs in PHP. No JavaScript runtime or network access is required.

## Installation

```sh
composer require extead/ua-parser-php
```

## Usage

```php
<?php

require 'vendor/autoload.php';

use Extead\UAParser\UAParser;

$ua = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 '
    . '(KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.2849.46';

$parser = new UAParser($ua);
$result = $parser->getResult();

echo $result['browser']['name'];  // Edge
echo $result['browser']['major']; // 130
echo $result['engine']['name'];   // Blink

// Reuse the parser for another request.
$browser = $parser->setUA('Firefox/132.0')->getBrowser();
```

With no argument, the constructor reads `$_SERVER['HTTP_USER_AGENT']` if present.
Pass an empty string to explicitly parse an empty value. Missing fields are
`null`. You can also call `getUA()`, `getEngine()`, `getOS()`, `getDevice()`
and `getCPU()` individually.

## Upgrading from the 0.7.14 rules

- The result keys stay the same. Some names and classifications have changed,
  including Blink detection for Chromium browsers. Mapped Windows versions
  such as `'10'` are strings.
- For inputs longer than 500 bytes, the constructor and `setUA()` remove leading
  whitespace and keep the first 500 bytes. `getUA()` returns this bounded value.
- Detection uses only the supplied string. Browsers may omit the device model
  or report a fixed OS version. For example, Windows NT 10.0 can also appear
  on Windows 11.

## Custom rules

An extension supplies alternating lists of PCRE patterns and capture mappings.
Custom rules take priority for that parser instance. Use trusted rules only.

```php
$extensions = [
    'browser' => [
        ['~ExampleApp/([0-9.]+)~i'],
        ['version', ['name', 'Example App']],
    ],
];
$parser = new UAParser('ExampleApp/3.2', $extensions);
```

## Development

Run the test suite in Docker from the repository root.

```sh
docker run --rm -v "$PWD:/app" -w /app composer:2 install
docker run --rm -v "$PWD:/app" -w /app composer:2 test
```

To regenerate the rules and five fixture sets, run the following with Node.js
and a local checkout of the upstream 1.0.42 tag.

```sh
node tools/import.mjs /path/to/ua-parser-js
```

The importer executes the pinned table definitions. For a new release, review
the source, license, regex syntax and transformations before updating the SHA-256
in `tools/upstream.json`. Regenerate, inspect the diff and rerun the tests.
The upstream copyright and license are in [LICENSE-UAParser.md](LICENSE-UAParser.md).

## Release lines

This is the 1.x line (GPL-2.0-only OR MIT). It follows MIT-licensed 1.x
upstream releases. Keep AGPL-derived changes on the separate PHP 8.2+ 2.x
line. Never merge that branch back here.

The weekly rules workflow must be present on the default GitHub branch
and both release branches must exist on GitHub. It checks each major
separately and produces a tested patch for review without pushing changes.
For a newer trusted tag use `node tools/import.mjs /path/to/checkout --update`.
This executes upstream JavaScript and updates `tools/upstream.json`.
Review changes to the license and generated files before merging.
