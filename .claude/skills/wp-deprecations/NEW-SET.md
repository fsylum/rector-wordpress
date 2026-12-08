# Build a new version set

`<prev>` is the newest set before X.Y. The files below follow the `<prev>` set and its tests; `git log --diff-filter=A --stat -- config/sets/wp-<prev>.php` shows the commit that added it, as a model of the layout. Leave out anything else that commit did, such as deleting an older level test.

## Files

1. **`config/sets/wp-X.Y.php`**:
   - Imports `../config.php`, then has one `ruleWithConfiguration` block per rule, with blocks sorted by class name as written and entries sorted inside each block. When a set uses both the `FuncCall\` and `MethodCall\` variant of a rule, alias them `Func…` and `Method…`, as `wp-3.5.php` does.
   - `use` statements sorted alphabetically.
   - Ends with the `TODO: these are not handled currently` comment. Its sections (`ACTIONS`, `ARGUMENTS`, `CLASSES`, `CONSTANTS`, `FILES`, `FILTERS`, `FUNCTIONS`, `HEADERS`, `METHODS`, `PROPERTIES`) and the lines inside them go in alphabetical order.
2. **Set constants**:
   - `WP_X_Y` goes directly after `WP_<prev>` in `src/Set/WordPressSetList.php`. Constants such as `WP_EXTRA` follow it, so it does not go at the end of the file.
   - `UP_TO_WP_X_Y` goes after `UP_TO_WP_<prev>` in `src/Set/WordPressLevelSetList.php`.
   - Each new constant keeps its block's `=` alignment.
3. **`config/sets/level/up-to-wp-X.Y.php`** registers `WP_X_Y` and `UP_TO_WP_<prev>`.
4. **`tests/Rector/Sets/WpXY/`** holds a test class and `test_fixture.php.inc`. The fixture has one call for each rule entry, plus one call each rule must leave alone, for example the same function without the removed argument.
5. **Level test**:
   - `git mv` `tests/Rector/Sets/Level/UpToWp<prev>` to `UpToWpXY`, then rename the test class and its config path.
   - Append a `// X.Y` section to both halves of the fixture, with one call per rule. The set's own fixture already covers every entry.
6. **`README.md`**: every `WP_<prev>` and `UP_TO_WP_<prev>`, the "0.71 up to" sentences, and the supported versions list.

## Proof

Run `composer install` first if `vendor/` is missing.

- **Red, then green**: point each new test at the `<prev>` config once and watch it go red, then point it back and watch it go green.
- **Checks**: `vendor/bin/phpunit`, `composer phpstan`, `composer pint-test` and `composer rector-dry-run` all pass.
- **End to end**, the way a user installs the package:
  1. Copy the package to a directory outside the repo:
     ```sh
     git ls-files -co --exclude-standard | grep -v '^vendor/' | rsync -a --files-from=- . <copy>/
     ```
  2. In a throwaway project, require it through a Composer path repository (`"options": {"symlink": false}`, with `"minimum-stability": "dev"`).
  3. Run `vendor/bin/rector process --dry-run` with `WordPressLevelSetList::UP_TO_WP_X_Y` on a file that calls each converted symbol. Exit code 2 means Rector found changes.
  4. Read the diff and check that every rule entry appears in it. "Applied rules" lists only class names, so it is not enough.

## Report

- A table of the conversions: deprecated symbol, what it becomes, and why that is exact.
- The TODO list.
- Every judgment call, especially any removal that changes a value someone could still read.
- The proof above, with the commands.
