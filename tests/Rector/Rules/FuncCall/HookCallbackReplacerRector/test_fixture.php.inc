<?php

add_action('wp_head', 'noindex', 1);
add_filter('wp_head', 'noindex');
remove_action('wp_head', 'noindex', 1);
$hooked = has_action('wp_head', 'noindex');

add_action('old_head', 'old_callback', 20, 0);
remove_action('old_head', 'old_callback', 20);
$hooked = has_action('old_head', 'old_callback');
$priority = has_action('old_head', 'old_callback', 20);

add_action('wp_head', 'other_callback');
add_action('wp_footer', 'noindex');
add_action($hook, 'noindex');
add_action('wp_head', $callback);
add_action(hook_name: 'wp_head', callback: 'noindex');
add_action(...$arguments);
do_action('wp_head', 'noindex');
$callable = add_action(...);

?>
-----
<?php

add_filter('wp_robots', 'wp_robots_noindex');
add_filter('wp_robots', 'wp_robots_noindex');
remove_filter('wp_robots', 'wp_robots_noindex');
$hooked = has_filter('wp_robots', 'wp_robots_noindex');

add_action('new_head', 'new_callback', 9);
remove_action('new_head', 'new_callback', 9);
$hooked = has_action('new_head', 'new_callback');
$priority = has_action('new_head', 'new_callback', 9);

add_action('wp_head', 'other_callback');
add_action('wp_footer', 'noindex');
add_action($hook, 'noindex');
add_action('wp_head', $callback);
add_action(hook_name: 'wp_head', callback: 'noindex');
add_action(...$arguments);
do_action('wp_head', 'noindex');
$callable = add_action(...);

?>
