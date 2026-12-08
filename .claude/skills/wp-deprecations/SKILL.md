---
name: wp-deprecations
description: Build the Rector set for a WordPress version's deprecations, or audit an existing set. Usage /wp-deprecations <version>
disable-model-invocation: true
argument-hint: <version>
---

Target version: `$ARGUMENTS` (call it X.Y). If `config/sets/wp-X.Y.php` exists, this run is an **audit** of that set; otherwise it **builds** a new one.

## 1. Get the source

Find the newest build of X.Y: `curl -s 'https://api.wordpress.org/core/version-check/1.7/?channel=beta'` lists the newest RC or beta and the stable releases.

- **Build**: X.Y itself, the latest X.Y.N if it has shipped, otherwise its newest RC or beta.
- **Audit**: the latest stable release. Core keeps every deprecated symbol, tagged with the version that deprecated it, so the newest release holds them all.

Also download the latest release of the version before X.Y (7.1.5 for 7.2) for step 3. Unzip each archive into its own empty directory outside the repo, from `https://downloads.wordpress.org/release/wordpress-<version>.zip`.

Done when both trees are unpacked and `wp-includes/version.php` in each shows the version you meant to download.

## 2. List the deprecations

```sh
php .claude/skills/wp-deprecations/scripts/find-deprecations.php <wordpress-dir> --version=X.Y
```

It prints one line per symbol: kind, symbol, version, markers (`tag` = `@deprecated` docblock, `call` = `_deprecated_*()` or `*_deprecated()` call), and locations, followed by a `note:` line carrying the docblock text and the replacement core names.

`--version=X.Y` also matches the point releases X.Y.N, and those belong to the `wp-X.Y` set. A version with no set line of its own goes to the first set after it, never the one before: 0.72 goes to `wp-1.0`, 1.3.0 (never released, shipped as 1.5) goes to `wp-1.5`, and `MU` goes to `wp-3.0`. `--versions` lists every version found, so you can see which of these map to the set; run the script once for each.

A call that passes its version in a variable has no literal version, so `--version` never matches it. `--unversioned` lists those as `call` lines, each with the variable it passes. Read the source for each one's version, and add it to your list when that version maps to the set.

Done when you hold the full list for every version that maps to the set.

## 3. Decide each symbol

For every symbol on the list, read the deprecated body and the replacement's body in the target tree. Then grep the previous release for how core used it: called directly, or hooked with `add_action` / `add_filter`. Pick one outcome from the reference below.

The rules convert calls. A callback passed by name (`add_action('init', 'old_function')`) stays as it is, apart from the two hook cases below.

A conversion is **exact** when the converted code behaves on version X.Y the way the deprecated call does. Read the replacement's body before calling a conversion exact:

- Since 6.4, core's replacements of a `print_*` function by a `wp_enqueue_*` function (emoji, embed and admin bar styles, the skip link, the 6.9 auto-sizes fix) return early unless the old callback is still hooked. Renaming a direct call there can print nothing, and `remove_action(<old hook>, <old callback>)` is still the supported way to switch them off. Leave both direct calls and hook calls unconverted, and add the direct call to TODO as `name (called directly)`.
- When core really moved a callback to a new hook (6.6 `wp_render_elements_support_styles`), convert the hook calls with `HookCallbackReplacerRector`.

Exact allows two differences: the new call returns a value where the old one returned void, and a deprecated filter or action the old body fired, whose result it ignored, no longer fires.

The method rules (`MethodCallToFuncCallRector`, `MethodCall\ReturnFirstArgumentRector`, `RemoveMethodCallRector`) match a call by its class, which they resolve through `vendor/php-stubs/wordpress-stubs`. Grep the stubs for each class you configure; a method rule on a class missing from the stubs never fires, so that method goes to TODO until the stubs catch up.

Done when every symbol from step 2 has an outcome: a rule entry or a TODO line.

### Outcomes

Use Rector's built-in rules where one fits: `RenameFunctionRector`, `RenameMethodRector`, `RemoveFuncCallRector`, `RemoveFuncCallArgRector`. Use the custom rules in `src/Rules/` for the shapes the built-ins lack. Grep `config/sets/` for a rule's name to copy its configuration.

| Deprecated body | Outcome |
|---|---|
| Calls the replacement with the same arguments | `RenameFunctionRector`, or `RenameMethodRector` with `MethodCallRename` |
| Calls the replacement with extra fixed arguments | `RenameFunctionWithArgumentsRector` |
| Returns its first argument unchanged | `ReturnFirstArgumentRector`: `FuncCall\` for functions, `MethodCall\` for methods |
| Returns a constant | Rename to `__return_true`, `__return_false`, `__return_empty_string`, `__return_empty_array`, `__return_null` or `__return_zero`; for methods use `MethodCallToFuncCallRector`, for static calls `StaticCallToFuncCallRector` |
| Has no effect on X.Y: empty, or prints only a value core no longer fills, and returns nothing | `RemoveFuncCallRector` or `RemoveMethodCallRector` |
| Ignores one argument | `RemoveFuncCallArgRector` |
| Hook renamed | `ArgumentValueReplacerRector` on the hook-name argument of `add_action`, `add_filter` and the like |
| Anything else: exits, dies, sets globals or other state, does real work with no replacement; a constant, property, class or file; a hook with no replacement | A TODO line |

A TODO line is the symbol name, `Class::method`, `Class::$property`, a file path, or `function:N` for an argument. Add a short reason in parentheses when the reason it stays unconverted is not obvious from the symbol, as in `wp_ajax_wp_compression_test (dies)`.

Argument numbers differ by place: TODO lines count from 1 (`the_author:2` is the second argument), while rule objects such as `RemoveFuncCallArg` count from 0.

## 4. Finish

- **Build**: follow [NEW-SET.md](NEW-SET.md).
- **Audit**: follow [AUDIT.md](AUDIT.md).
