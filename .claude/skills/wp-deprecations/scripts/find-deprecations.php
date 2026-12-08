<?php

/*
 * Lists every deprecation in a WordPress source tree, grouped by symbol.
 *
 * Usage: php find-deprecations.php <wordpress-dir> [--version=X.Y | --versions | --unversioned]
 *
 *   --version=X.Y   only deprecations whose version is X.Y or X.Y.N
 *   --versions      every deprecation version found, with how many symbols carry it
 *   --unversioned   only deprecations with no literal version: @deprecated tags without one, and calls
 *                   that pass the version in a variable
 *
 * It reads five markers: @deprecated tags, the _deprecated_*() calls, _deprecated_argument() calls,
 * apply_filters_deprecated() / do_action_deprecated() calls, and "@since X.Y The $x parameter was deprecated"
 * docblock lines (marker "since"), the only trace some deprecated arguments leave. Calls are read with the tokenizer, so a
 * version written on a later line than the call is still found. wp-content/ (bundled plugins and themes)
 * is skipped.
 */

$root = rtrim($argv[1] ?? '', '/');

if ($root === '' || !is_dir($root . '/wp-includes')) {
    fwrite(STDERR, "Usage: php find-deprecations.php <wordpress-dir> [--version=X.Y | --versions | --unversioned]\n");

    exit(1);
}

$versionFilter = null;
$unversioned   = false;
$listVersions  = false;

foreach (array_slice($argv, 2) as $option) {
    if (str_starts_with($option, '--version=')) {
        $versionFilter = mb_substr($option, mb_strlen('--version='));
    } elseif ($option === '--unversioned') {
        $unversioned = true;
    } elseif ($option === '--versions') {
        $listVersions = true;
    }
}

const CALL_MARKERS = [
    '_deprecated_function'     => 'call',
    '_deprecated_constructor'  => 'call',
    '_deprecated_class'        => 'call',
    '_deprecated_file'         => 'call',
    '_deprecated_argument'     => 'argument',
    'apply_filters_deprecated' => 'filter',
    'do_action_deprecated'     => 'action',
];

const BUNDLED_LIBRARY_DIRECTORIES = [
    'wp-includes/ID3/', 'wp-includes/PHPMailer/', 'wp-includes/Requests/', 'wp-includes/SimplePie/',
    'wp-includes/sodium_compat/', 'wp-includes/Text/',
];

const STATEMENT_KINDS = [
    'apply_filters'           => 'filter',
    'apply_filters_ref_array' => 'filter',
    'define'                  => 'constant',
    'do_action'               => 'action',
    'do_action_ref_array'     => 'action',
];

const DECLARATION_MODIFIERS = [
    T_WHITESPACE, T_PUBLIC, T_PROTECTED, T_PRIVATE, T_STATIC, T_ABSTRACT, T_FINAL, T_READONLY, T_VAR,
    T_STRING, T_NAME_QUALIFIED, T_NAME_FULLY_QUALIFIED, T_ARRAY, T_CALLABLE, '?', '|', '&',
];

$entries = [];

$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));

foreach ($files as $file) {
    $path     = $file->getPathname();
    $relative = mb_substr($path, mb_strlen($root) + 1);

    if (!str_ends_with($path, '.php') || str_starts_with($relative, 'wp-content/')) {
        continue;
    }

    scanFile($relative, file_get_contents($path), $entries);
}

$versionless = array_filter($entries, static fn ($entry) => !isVersion($entry['version']));
$entries     = array_filter($entries, static fn ($entry) => isVersion($entry['version']));

if ($unversioned) {
    foreach ($versionless as $entry) {
        printf("%-9s %-60s %-4s %s\n", $entry['kind'], $entry['symbol'], $entry['marker'], $entry['location']);

        if ($entry['version'] !== '') {
            echo str_repeat(' ', 10) . "version: {$entry['version']}\n";
        }
    }
    printf("\n%d deprecations without a literal version\n", count($versionless));

    exit(0);
}

if ($listVersions) {
    $symbolsByVersion = [];

    foreach ($entries as $entry) {
        $symbolsByVersion[$entry['version']][$entry['kind'] . ' ' . $entry['symbol']] = true;
    }

    uksort($symbolsByVersion, 'version_compare');

    foreach ($symbolsByVersion as $version => $symbols) {
        printf("%-8s %d\n", $version, count($symbols));
    }

    exit(0);
}

$groups        = [];
$versionsByKey = [];

foreach ($entries as $entry) {
    $versionsByKey[$entry['kind'] . ' ' . $entry['symbol']][$entry['version'] . ' (' . $entry['marker'] . ')'] = $entry['version'];
}

foreach ($entries as $entry) {
    if ($versionFilter !== null && !versionMatches($entry['version'], $versionFilter)) {
        continue;
    }

    $key = $entry['kind'] . ' ' . $entry['symbol'];
    $groups[$key] ??= ['kind' => $entry['kind'], 'symbol' => $entry['symbol'], 'versions' => [], 'markers' => [], 'notes' => [], 'locations' => []];
    $groups[$key]['versions'][$entry['version']]   = true;
    $groups[$key]['markers'][$entry['marker']]     = true;
    $groups[$key]['locations'][$entry['location']] = true;

    if ($entry['note'] !== '') {
        $groups[$key]['notes'][$entry['note']] = true;
    }
}

$kindOrder = array_flip(['file', 'class', 'constant', 'function', 'method', 'property', 'argument', 'filter', 'action', 'other']);
uasort($groups, static fn ($a, $b) => [$kindOrder[$a['kind']], $a['symbol']] <=> [$kindOrder[$b['kind']], $b['symbol']]);

foreach ($groups as $group) {
    printf(
        "%-9s %-60s %-10s %-14s %s\n",
        $group['kind'],
        $group['symbol'],
        implode(',', array_keys($group['versions'])),
        implode(',', array_keys($group['markers'])),
        implode('  ', array_keys($group['locations']))
    );

    foreach (array_keys($group['notes']) as $note) {
        echo str_repeat(' ', 10) . "note: {$note}\n";
    }

    $otherVersions = array_keys(array_filter(
        $versionsByKey[$group['kind'] . ' ' . $group['symbol']],
        static fn ($version) => !isset($group['versions'][$version])
    ));

    if ($otherVersions !== []) {
        echo str_repeat(' ', 10) . 'note: also deprecated at ' . implode(', ', $otherVersions) . "\n";
    }

    foreach (array_keys($group['locations']) as $location) {
        if (array_filter(BUNDLED_LIBRARY_DIRECTORIES, static fn ($directory) => str_starts_with($location, $directory)) !== []) {
            echo str_repeat(' ', 10) . "note: bundled library; the version may be the library's own, not WordPress's\n";

            break;
        }
    }
}

$counts = array_count_values(array_column($groups, 'kind'));
ksort($counts);
echo "\n" . count($groups) . ' symbols';

foreach ($counts as $kind => $count) {
    echo ", {$count} {$kind}";
}
echo "\n";

function versionMatches(string $version, string $filter): bool
{
    return $version === $filter || str_starts_with($version, $filter . '.');
}

function scanFile(string $relative, string $source, array &$entries): void
{
    $tokens            = token_get_all($source);
    $count             = count($tokens);
    $depth             = 0;
    $scopes            = [];
    $pendingScope      = null;
    $isFirstDocComment = true;

    for ($i = 0; $i < $count; $i++) {
        $token = $tokens[$i];
        $id    = is_array($token) ? $token[0] : $token;

        if ($id === '{' || $id === T_CURLY_OPEN || $id === T_DOLLAR_OPEN_CURLY_BRACES) {
            $depth++;

            if ($id === '{' && $pendingScope !== null) {
                $scopes[]     = $pendingScope + ['depth' => $depth];
                $pendingScope = null;
            }

            continue;
        }

        if ($id === '}') {
            if ($scopes !== [] && end($scopes)['depth'] === $depth) {
                array_pop($scopes);
            }
            $depth--;

            continue;
        }

        if ($id === ';') {
            $pendingScope = null;

            continue;
        }

        if (in_array($id, [T_CLASS, T_INTERFACE, T_TRAIT, T_ENUM], true)) {
            $previous = previousSignificant($tokens, $i);

            if ($previous === T_DOUBLE_COLON) {
                continue;
            }

            $name         = nextTokenOfType($tokens, $i, T_STRING);
            $pendingScope = ['type' => 'class', 'name' => $previous === T_NEW ? 'class@anonymous' : $name];

            continue;
        }

        if ($id === T_FUNCTION || $id === T_FN) {
            $next = nextSignificantIndex($tokens, $i);

            if ($next !== null && $tokens[$next] === '&') {
                $next = nextSignificantIndex($tokens, $next);
            }

            $name         = ($next !== null && is_array($tokens[$next]) && $tokens[$next][0] === T_STRING) ? $tokens[$next][1] : '{closure}';
            $pendingScope = ['type' => 'function', 'name' => $name];

            continue;
        }

        if ($id === T_DOC_COMMENT) {
            $isFileDoc         = $isFirstDocComment && str_contains($token[1], '@package');
            $isFirstDocComment = false;

            $location = $relative . ':' . $token[2];

            if (preg_match_all('/@since[ \t]+(\S+)[ \t]+([^\n]*\b(?:parameter|argument)\b[^\n]*\bdeprecated\b[^\n]*)/i', $token[1], $sinceMatches, PREG_SET_ORDER)) {
                $symbol = describeDeclaration($tokens, $i, $scopes)[1];

                foreach ($sinceMatches as $sinceMatch) {
                    $entries[] = ['kind' => 'argument', 'symbol' => $symbol, 'version' => $sinceMatch[1], 'marker' => 'since', 'note' => trim($sinceMatch[2]), 'location' => $location];
                }
            }

            if (!preg_match('/@deprecated\b[ \t]*([^\s*]*)([^\n]*)/', $token[1], $match)) {
                continue;
            }

            $version         = isVersion($match[1]) ? $match[1] : '';
            $note            = trim(($version === '' ? $match[1] : '') . $match[2]);
            [$kind, $symbol] = $isFileDoc ? ['file', $relative] : describeDeclaration($tokens, $i, $scopes);

            if ($kind === 'hookdoc') {
                continue;
            }

            $entries[] = ['kind' => $kind, 'symbol' => $symbol, 'version' => $version, 'marker' => 'tag', 'note' => $note, 'location' => $location];

            continue;
        }

        if ($id !== T_STRING || !isset(CALL_MARKERS[$token[1]])) {
            continue;
        }

        $previous = previousSignificant($tokens, $i);
        $open     = nextSignificantIndex($tokens, $i);

        if (in_array($previous, [T_FUNCTION, T_OBJECT_OPERATOR, T_DOUBLE_COLON, T_NULLSAFE_OBJECT_OPERATOR], true) || $open === null || $tokens[$open] !== '(') {
            continue;
        }

        $arguments = readArguments($tokens, $open);
        $marker    = $token[1];
        $location  = $relative . ':' . $token[2];

        if (in_array($marker, ['apply_filters_deprecated', 'do_action_deprecated'], true)) {
            $entries[] = [
                'kind'     => CALL_MARKERS[$marker],
                'symbol'   => unquote($arguments[0] ?? ''),
                'version'  => unquote($arguments[2] ?? ''),
                'marker'   => 'call',
                'note'     => replacementNote($arguments[3] ?? '', $arguments[4] ?? ''),
                'location' => $location,
            ];

            continue;
        }

        $symbol = resolveSymbol($arguments[0] ?? '', $scopes, $relative);
        $kind   = match ($marker) {
            '_deprecated_argument'                         => 'argument',
            '_deprecated_file'                             => 'file',
            '_deprecated_class', '_deprecated_constructor' => 'class',
            default                                        => str_contains($symbol, '::') ? 'method' : 'function',
        };

        $entries[] = [
            'kind'     => $kind,
            'symbol'   => $symbol,
            'version'  => unquote($arguments[1] ?? ''),
            'marker'   => 'call',
            'note'     => $marker === '_deprecated_constructor' ? 'constructor' : replacementNote($arguments[2] ?? '', ''),
            'location' => $location,
        ];
    }
}

function describeDeclaration(array $tokens, int $docIndex, array $scopes): array
{
    $class = currentClass($scopes);

    if ($scopes !== [] && end($scopes)['type'] === 'function') {
        return describeStatement($tokens, $docIndex);
    }

    for ($i = $docIndex + 1, $count = count($tokens); $i < $count; $i++) {
        $token = $tokens[$i];
        $id    = is_array($token) ? $token[0] : $token;

        if ($id === T_ATTRIBUTE) {
            $i = skipBalanced($tokens, $i, '[', ']');

            continue;
        }

        if ($id === T_COMMENT) {
            continue;
        }

        if ($id === T_FUNCTION) {
            $name = nextTokenOfType($tokens, $i, T_STRING);

            return $class === null ? ['function', $name] : ['method', "{$class}::{$name}"];
        }

        if (in_array($id, [T_CLASS, T_INTERFACE, T_TRAIT, T_ENUM], true)) {
            return ['class', nextTokenOfType($tokens, $i, T_STRING)];
        }

        if ($id === T_CONST) {
            $name = constantName($tokens, $i);

            return ['constant', $class === null ? $name : "{$class}::{$name}"];
        }

        if ($id === T_VARIABLE) {
            return $class === null ? describeStatement($tokens, $docIndex) : ['property', "{$class}::{$token[1]}"];
        }

        if ($id === T_STRING && in_array($token[1], ['apply_filters_deprecated', 'do_action_deprecated'], true)) {
            return ['hookdoc', ''];
        }

        if ($id === T_STRING && $token[1] === 'define') {
            $open = nextSignificantIndex($tokens, $i);

            return ['constant', unquote(readArguments($tokens, $open)[0] ?? '')];
        }

        if (in_array($id, DECLARATION_MODIFIERS, true)) {
            continue;
        }

        return ['other', trim(is_array($token) ? $token[1] : $token)];
    }

    return ['other', ''];
}

/**
 * A docblock inside a function body, or above a file-level variable, documents a statement, not a declaration.
 * A statement that fires a deprecated hook is already covered by that call's own entry; one that fires a plain
 * hook or defines a constant names what the docblock deprecates.
 */
function describeStatement(array $tokens, int $docIndex): array
{
    $first = null;

    for ($i = $docIndex + 1, $count = count($tokens); $i < $count; $i++) {
        $token = $tokens[$i];
        $id    = is_array($token) ? $token[0] : $token;

        if ($id === ';' || $id === '{') {
            break;
        }

        if ($id === T_STRING && in_array($token[1], ['apply_filters_deprecated', 'do_action_deprecated'], true)) {
            return ['hookdoc', ''];
        }

        if ($id === T_STRING && isset(STATEMENT_KINDS[$token[1]]) && ($open = nextSignificantIndex($tokens, $i)) !== null && $tokens[$open] === '(') {
            return [STATEMENT_KINDS[$token[1]], unquote(readArguments($tokens, $open)[0] ?? '')];
        }

        if ($first === null && !in_array($id, [T_WHITESPACE, T_COMMENT], true)) {
            $first = trim(is_array($token) ? $token[1] : $token);
        }
    }

    return ['other', (string) $first];
}

function resolveSymbol(string $argument, array $scopes, string $relative): string
{
    $class    = currentClass($scopes);
    $function = currentFunction($scopes);

    return match (true) {
        in_array($argument, ['__FUNCTION__', '__METHOD__'], true) => $class === null ? (string) $function : "{$class}::{$function}",
        $argument === '__CLASS__' || $argument === 'self::class'  => (string) $class,
        str_contains($argument, '__FILE__')                       => $relative,
        default                                                   => unquote($argument),
    };
}

function currentClass(array $scopes): ?string
{
    foreach (array_reverse($scopes) as $scope) {
        if ($scope['type'] === 'class') {
            return $scope['name'];
        }
    }

    return null;
}

function currentFunction(array $scopes): ?string
{
    foreach (array_reverse($scopes) as $scope) {
        if ($scope['type'] === 'function' && $scope['name'] !== '{closure}') {
            return $scope['name'];
        }
    }

    return null;
}

function readArguments(array $tokens, int $open): array
{
    $arguments = [];
    $current   = '';
    $depth     = 0;

    for ($i = $open + 1, $count = count($tokens); $i < $count; $i++) {
        $token = $tokens[$i];
        $text  = is_array($token) ? $token[1] : $token;
        $id    = is_array($token) ? $token[0] : $token;

        if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
            continue;
        }

        if (in_array($id, ['(', '[', '{', T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true)) {
            $depth++;
        } elseif (in_array($id, [')', ']', '}'], true)) {
            if ($depth === 0) {
                break;
            }
            $depth--;
        } elseif ($id === ',' && $depth === 0) {
            $arguments[] = trim(preg_replace('/\s+/', ' ', $current));
            $current     = '';

            continue;
        }

        $current .= $text;
    }

    if (trim($current) !== '') {
        $arguments[] = trim(preg_replace('/\s+/', ' ', $current));
    }

    return $arguments;
}

function skipBalanced(array $tokens, int $start, string $open, string $close): int
{
    $depth = 1;

    for ($i = $start + 1, $count = count($tokens); $i < $count; $i++) {
        $id = is_array($tokens[$i]) ? $tokens[$i][0] : $tokens[$i];

        if ($id === $open || $id === T_ATTRIBUTE) {
            $depth++;
        } elseif ($id === $close && --$depth === 0) {
            return $i;
        }
    }

    return $i;
}

function constantName(array $tokens, int $constIndex): string
{
    for ($i = $constIndex + 1, $count = count($tokens); $i < $count; $i++) {
        if ($tokens[$i] === '=') {
            $previous = previousSignificantIndex($tokens, $i);

            return is_array($tokens[$previous]) ? $tokens[$previous][1] : '';
        }
    }

    return '';
}

function nextTokenOfType(array $tokens, int $start, int $type): string
{
    for ($i = $start + 1, $count = count($tokens); $i < $count; $i++) {
        if (is_array($tokens[$i]) && $tokens[$i][0] === $type) {
            return $tokens[$i][1];
        }

        if (in_array($tokens[$i], ['{', '(', ';'], true)) {
            return '';
        }
    }

    return '';
}

function nextSignificantIndex(array $tokens, int $start): ?int
{
    for ($i = $start + 1, $count = count($tokens); $i < $count; $i++) {
        if (!is_array($tokens[$i]) || !in_array($tokens[$i][0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
            return $i;
        }
    }

    return null;
}

function previousSignificantIndex(array $tokens, int $start): ?int
{
    for ($i = $start - 1; $i >= 0; $i--) {
        if (!is_array($tokens[$i]) || !in_array($tokens[$i][0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
            return $i;
        }
    }

    return null;
}

function previousSignificant(array $tokens, int $start): null|int|string
{
    $index = previousSignificantIndex($tokens, $start);

    if ($index === null) {
        return null;
    }

    return is_array($tokens[$index]) ? $tokens[$index][0] : $tokens[$index];
}

function isVersion(string $value): bool
{
    return (bool) preg_match('/^(\d+(\.\d+)*|MU)$/', $value);
}

function unquote(string $value): string
{
    if (preg_match('/^([\'"])(.*)\1$/s', $value, $match)) {
        return $match[2];
    }

    return $value;
}

function replacementNote(string $replacement, string $message): string
{
    $parts       = [];
    $replacement = unquote($replacement);

    if ($replacement !== '' && $replacement !== 'null' && $replacement !== "''") {
        $parts[] = "use {$replacement}";
    }

    if ($message !== '' && $message !== 'null' && $message !== "''") {
        $parts[] = $message;
    }

    return implode('; ', $parts);
}
