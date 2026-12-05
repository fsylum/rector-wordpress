<?php

get_the_author('foo');
the_author_posts_link('foo');
$foo = get_autotoggle(1);

wp_get_post_cats(1, 2);
wp_set_post_cats(1, 2, ['foo', 'bar']);

links_popup_script();

get_link(1);
get_settings('foo');
tinymce_include();

function wp21_user_id(WP_User $user) {
    $id = $user->id;
    $user->id = 5;
    return isset($user->id);
}

?>
-----
<?php

get_the_author();
the_author_posts_link();
$foo = 0;

wp_get_post_categories(2);
wp_set_post_categories(2, ['foo', 'bar']);

get_bookmark(1);
get_option('foo');
wp_tiny_mce();

function wp21_user_id(WP_User $user) {
    $id = $user->ID;
    $user->ID = 5;
    return isset($user->ID);
}

?>
