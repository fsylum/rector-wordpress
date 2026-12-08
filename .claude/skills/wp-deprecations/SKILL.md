---
name: wp-deprecations
description: Build the Rector set for a WordPress version's deprecations, or audit an existing set. Usage /wp-deprecations <version>
disable-model-invocation: true
argument-hint: <version>
---

Target version: `$ARGUMENTS` (call it X.Y). If `config/sets/wp-X.Y.php` exists, this run is an **audit** of that set; otherwise it **builds** a new one.

## 1. Get the source

Find the newest build of X.Y: `curl -s 'https://api.wordpress.org/core/version-check/1.7/?channel=beta'` lists the newest RC or beta and the current stable releases. `https://api.wordpress.org/core/stable-check/1.0/` lists every release ever made.

- **Build**: X.Y itself: the latest X.Y.N if it has shipped, otherwise its newest RC or beta.
- **Audit**: the latest stable release, for the list. Core keeps deprecated symbols tagged with the version that deprecated them. Also download X.Y.0, and any X.Y.N that deprecated a symbol on the list, for the version check in step 3.

Also download the latest release of the version before X.Y (7.1.5 for 7.2), for step 3. Unzip each archive into its own empty directory outside the repo, from `https://downloads.wordpress.org/release/wordpress-<version>.zip`.

Done when every tree is unpacked and `wp-includes/version.php` in each shows the version you meant to download. A truncated download fails at `unzip`, so check its exit status.

## 2. List the deprecations

```sh
php .claude/skills/wp-deprecations/scripts/find-deprecations.php <wordpress-dir> --version=X.Y
```

It prints one line per symbol: kind, symbol, version, markers, and locations. The markers are:

- `tag`: an `@deprecated` docblock.
- `call`: a `_deprecated_*()` or `*_deprecated()` call.
- `since`: an `@since X.Y The $x parameter was deprecated` line, the only trace some deprecated arguments leave.

`note:` lines carry the docblock text and the replacement core names. They also flag two cases:

- **A symbol also deprecated at another version**: it belongs to the set of the earlier version, and the later set skips it.
- **A tag inside a bundled library** (PHPMailer, Requests, SimplePie and others): its version is often the library's own. Find the WordPress release that shipped it.

An `other` line is a docblock above a statement the script cannot name; open its location.

`--version=X.Y` also matches the point releases X.Y.N, and those belong to the `wp-X.Y` set. A version with no set line of its own goes to the first set after it, never the one before: 0.72 goes to `wp-1.0`, 1.3.0 (never released, shipped as 1.5) goes to `wp-1.5`, and `MU` goes to `wp-3.0`. `--versions` lists every version found, so you can see which of these map to the set; run the script once for each.

Two sources have no literal version for `--version` to match:

- **Calls that pass the version in a variable.** `--unversioned` lists them as `call` lines, each with the variable it passes. Read the source for each one's version.
- **Deprecations raised with `trigger_error(…, E_USER_DEPRECATED)`**, such as the `Requests_*` class map in 6.2. The script does not see these at all. Grep for them.

A `$deprecated` parameter documented only as "Not used.", with no version anywhere, is out of scope.

Done when you hold the full list for every version that maps to the set.

## 3. Decide each symbol

For every symbol on the list, read the deprecated body and the replacement's body in the target tree. Then grep the previous release for how core used it: called directly, or hooked with `add_action` / `add_filter`. Pick one outcome from the reference below.

A conversion must run on the release that deprecated the symbol: X.Y.0 for most, X.Y.N for a point-release deprecation. Someone on that release who applies `UP_TO_WP_X_Y` gets working code. So confirm in that release's tree that each replacement exists, with the signature the converted call uses. When the replacement arrives in a later version A.B:

- add the TODO line `name (<replacement> arrives in A.B; converted by wp-A.B)`;
- put the conversion in `wp-A.B`.

`version_compare` the replacement's `@since` with the deprecating release to find candidates quickly. Then confirm each in an old release, because some `@since` tags are wrong.

The rules convert calls. A callback passed by name (`add_action('init', 'old_function')`) stays as it is, apart from the hook cases below.

A conversion is **exact** when the converted code behaves on version X.Y the way the deprecated call does. Read the replacement's body before calling a conversion exact. Exact allows only two differences:

- The new call returns a value where the old one returned void.
- A deprecated filter or action that the old body fired, and whose result it ignored, no longer fires.

Anything else is not exact, including:

- a replacement with narrower native parameter types, which throws `TypeError` where the old function accepted the value;
- a replacement that also adds output or side effects of its own;
- removing an argument the body still reads.

Hooks:

- Since 6.4, core's replacements of a `print_*` function by a `wp_enqueue_*` function (emoji, embed and admin bar styles, the skip link, the 6.9 auto-sizes fix) return early unless the old callback is still hooked. Renaming a direct call there can print nothing, and `remove_action(<old hook>, <old callback>)` is still the supported way to switch them off. Leave both direct calls and hook calls unconverted, and add the direct call to TODO as `name (called directly)`.
- When core really moved a callback to a new hook (6.6 `wp_render_elements_support_styles`), convert the hook calls with `HookCallbackReplacerRector`.
- A renamed hook is exact only when the new hook fires in the same places as the old one, with compatible arguments and the same input value. Check every place core fires the new hook.

The class-matching rules (`MethodCallToFuncCallRector`, `MethodCall\ReturnFirstArgumentRector`, `RemoveMethodCallRector`, `ParentConstructorCallRector`, and the built-in `RenameMethodRector`) resolve a call's class through `vendor/php-stubs/wordpress-stubs`.

- Grep the stubs for each class you configure. A rule on a class missing from the stubs never fires, so that method goes to TODO until the stubs catch up.
- Untyped variables, such as `global $wpdb; $wpdb->…`, resolve to no class, so the rule misses them. Add a TODO line `Class::method (untyped global $var)` beside each such rule.

Done when every symbol from step 2 has an outcome: a rule entry or a TODO line.

### Outcomes

Use Rector's built-in rules where one fits: `RenameFunctionRector`, `RenameMethodRector`, `RemoveFuncCallRector`, `RemoveFuncCallArgRector`. Use the custom rules in `src/Rules/` for the shapes the built-ins lack. Grep `config/sets/` for a rule's name to copy its configuration.

| Deprecated body | Outcome |
|---|---|
| Calls the replacement with the same arguments | `RenameFunctionRector`, or `RenameMethodRector` with `MethodCallRename` |
| Calls the replacement with extra fixed arguments | `ParameterAdderRector` for the arguments, plus `RenameFunctionRector`. `config/config.php` runs argument rules before renames. Use `RenameFunctionWithArgumentsRector` only when the rename must apply to calls with a given argument count |
| Returns its first argument unchanged | `ReturnFirstArgumentRector`: `FuncCall\` for functions, `MethodCall\` for methods |
| Returns a constant | Rename to `__return_true`, `__return_false`, `__return_empty_string`, `__return_empty_array`, `__return_null` or `__return_zero`. `__return_true`, `__return_false`, `__return_zero` and `__return_empty_array` arrived in 3.0, `__return_null` in 3.4, and `__return_empty_string` in 3.7. For methods use `MethodCallToFuncCallRector`; for static calls, `StaticCallToFuncCallRector` |
| Has no effect on X.Y: empty, or prints only a value core no longer fills, and returns nothing | `RemoveFuncCallRector` or `RemoveMethodCallRector` |
| Ignores one argument, which the body never reads | `RemoveFuncCallArgRector` |
| An empty subclass kept for back-compat | `RenameClassRector` to its parent |
| Hook renamed, and exact | `ArgumentValueReplacerRector` on the hook-name argument (argument 0) of `add_action`, `remove_action` and `has_action`, or of `add_filter`, `remove_filter` and `has_filter` |
| Anything else: exits, dies, sets globals or other state, does real work with no replacement; a constant, property, class, file, plugin header or usage pattern; a hook with no replacement | A TODO line |

A TODO line is one of:

- the symbol name, `Class::method`, or `Class::$property`;
- a file path;
- `function:N` for an argument;
- a header name under `HEADERS`;
- for a usage pattern, the file that raises it, with the pattern in parentheses.

Add a short reason in parentheses when the reason it stays unconverted is not obvious from the symbol, as in `wp_ajax_wp_compression_test (dies)`.

Argument numbers differ by place: TODO lines count from 1 (`the_author:2` is the second argument), while rule objects such as `RemoveFuncCallArg` count from 0.

## 4. Finish

- **Build**: follow [NEW-SET.md](NEW-SET.md).
- **Audit**: follow [AUDIT.md](AUDIT.md).
