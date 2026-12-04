<?php

add_filter('whitelist_options', 'foo');
add_filter('other_filter', 'foo');
add_settings_field('id', 'Title', 'cb', 'misc');
add_settings_field('id', 'Title', 'cb', page: 'misc');
add_settings_field('id', 'Title', 'cb', $page);
add_filter(...);

$hook = 'whitelist_options';
add_filter($hook, 'foo');
remove_filter($hook, 'foo');
add_filter($other = 'whitelist_options', 'foo');

htmlspecialchars('foo', encoding: 'latin1');
htmlspecialchars(encoding: 'latin1', string: 'foo');
htmlspecialchars('foo', double_encode: false);

?>
-----
<?php

add_filter('allowed_options', 'foo');
add_filter('other_filter', 'foo');
add_settings_field('id', 'Title', 'cb', 'general');
add_settings_field('id', 'Title', 'cb', page: 'misc');
add_settings_field('id', 'Title', 'cb', $page);
add_filter(...);

$hook = 'whitelist_options';
add_filter($hook, 'foo');
remove_filter($hook, 'foo');
add_filter($other = 'whitelist_options', 'foo');

htmlspecialchars('foo', encoding: 'UTF-8');
htmlspecialchars(encoding: 'UTF-8', string: 'foo');
htmlspecialchars('foo', double_encode: false);

?>
