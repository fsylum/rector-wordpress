<?php

block_core_navigation_block_contains_core_navigation(['foo']);

automatic_feed_links();
automatic_feed_links(false);
echo wp_specialchars($text);
echo wp_specialchars($text, ENT_QUOTES);
echo wp_specialchars(...$args);
$callback = wp_specialchars(...);

?>
-----
<?php

block_core_navigation_block_tree_has_block_type(['foo'], 'core/navigation');

add_theme_support('automatic-feed-links');
automatic_feed_links(false);
echo esc_html($text);
echo wp_specialchars($text, ENT_QUOTES);
echo wp_specialchars(...$args);
$callback = wp_specialchars(...);

?>
