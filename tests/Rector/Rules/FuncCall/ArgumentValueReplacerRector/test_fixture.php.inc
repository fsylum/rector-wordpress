<?php

add_filter('whitelist_options', 'foo');
add_filter('other_filter', 'foo');
add_settings_field('id', 'Title', 'cb', 'misc');
add_settings_field('id', 'Title', 'cb', page: 'misc');
add_settings_field('id', 'Title', 'cb', $page);
$hook = 'whitelist_options';
add_filter($hook, 'foo');
add_filter(...);

?>
-----
<?php

add_filter('allowed_options', 'foo');
add_filter('other_filter', 'foo');
add_settings_field('id', 'Title', 'cb', 'general');
add_settings_field('id', 'Title', 'cb', page: 'misc');
add_settings_field('id', 'Title', 'cb', $page);
$hook = 'whitelist_options';
add_filter('allowed_options', 'foo');
add_filter(...);

?>
