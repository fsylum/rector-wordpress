<?php

add_action('retreive_password', 'foo');
add_filter('rewrite_rules', 'foo');
comments_link('foo', 'bar');

remove_action('retreive_password', 'foo');
has_filter('rewrite_rules', 'foo');

?>
-----
<?php

add_action('retrieve_password', 'foo');
add_filter('mod_rewrite_rules', 'foo');
comments_link('foo');

remove_action('retrieve_password', 'foo');
has_filter('mod_rewrite_rules', 'foo');

?>
