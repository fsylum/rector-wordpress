# Audit an existing set

Compare the outcome you chose in step 3 for each symbol with what `config/sets/wp-X.Y.php` does: its rule entries and its TODO comment.

Report only items that need action:

- **Missing**: deprecated, but neither converted nor on the TODO list.
- **Handled wrongly**: the conversion is not exact.
- **Stale or wrong TODO**: a TODO line for something a rule could convert exactly, a wrong argument number, or a symbol that X.Y never deprecated.

For each item give what it is, its current status, whether the current decision is right, and the proposed fix as set configuration plus a before/after diff of user code. Leave out items the set already handles correctly.

`@deprecated` tags without a version (the `tag` lines of `--unversioned`) cannot be matched to a set. Sweep them only when asked.
