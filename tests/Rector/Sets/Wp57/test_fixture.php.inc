<?php

add_action('wp_head', 'noindex', 1);
remove_action('wp_head', 'wp_no_robots');
add_action('wp_head', 'wp_sensitive_page_meta');

?>
-----
<?php

add_filter('wp_robots', 'wp_robots_noindex');
remove_filter('wp_robots', 'wp_robots_no_robots');
add_action('wp_head', 'wp_sensitive_page_meta');

?>
