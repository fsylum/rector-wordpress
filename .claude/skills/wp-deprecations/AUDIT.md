# Audit an existing set

Compare the outcome you chose in step 3 for each symbol with what `config/sets/wp-X.Y.php` does: its rule entries and its TODO comment. Check both directions: every symbol on the list against the set, and every rule entry and TODO line in the set against the list.

A set entry with no line on the list is not necessarily stale. Newer releases have dropped some deprecation markers, such as `wp_create_thumbnail`'s argument, deprecated in 1.2. So look for the entry's symbol in the X.Y.0 tree and in the release before it, and call it stale only when neither shows a deprecation at X.Y.

Report only items that need action:

- **Missing**: deprecated, but neither converted nor on the TODO list.
- **Handled wrongly**: the conversion is not exact, or its replacement does not exist with that signature in the release that deprecated the symbol.
- **Stale or wrong TODO**: one of these:
  - a TODO line for something a rule could convert exactly;
  - a wrong argument number;
  - a symbol that X.Y never deprecated;
  - an entry that belongs in another set.

For each item give what it is, its current status, whether the current decision is right, and the proposed fix as set configuration plus a before/after diff of user code. Leave out items the set already handles correctly.

`@deprecated` tags without a version (the `tag` lines of `--unversioned`) cannot be matched to a set. Sweep them only when asked.
