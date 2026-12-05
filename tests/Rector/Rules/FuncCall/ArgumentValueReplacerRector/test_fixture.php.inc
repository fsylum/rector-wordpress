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

current_user_can(8);
current_user_can('10');
current_user_can('edit_posts');
current_user_can($level);
current_user_can(-1);
current_user_can(1.5);

?>
-----
<?php

add_filter('allowed_options', 'foo');
add_filter('other_filter', 'foo');
add_settings_field('id', 'Title', 'cb', 'general');
add_settings_field('id', 'Title', 'cb', page: 'general');
add_settings_field('id', 'Title', 'cb', $page);
add_filter(...);

$hook = 'whitelist_options';
add_filter($hook, 'foo');
remove_filter($hook, 'foo');
add_filter($other = 'whitelist_options', 'foo');

htmlspecialchars('foo', encoding: 'UTF-8');
htmlspecialchars(encoding: 'UTF-8', string: 'foo');
htmlspecialchars('foo', double_encode: false);

current_user_can('level_8');
current_user_can('level_10');
current_user_can('edit_posts');
current_user_can($level);
current_user_can(-1);
current_user_can(1.5);

?>
