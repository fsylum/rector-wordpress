<?php

add_settings_field('foo', 'bar', 'baz', 'misc');
add_settings_section('foo', 'bar', 'baz', 'misc');
register_setting('misc', 'foo');
unregister_setting('misc', 'foo');

get_blog_list(1, 2, 'foo');
get_user_option('foo', 1, 'bar');
newblog_notify_siteadmin(1, 'foo');
redirect_this_site('foo');
update_posts_count('foo');
update_user_status(1, 'foo', 2, 'bar');

clear_global_post_cache(1);
codepress_footer_js();
codepress_get_lang('foo');
deactivate_sitewide_plugin();
use_codepress();
wpmu_menu();

get_user_details('foo');

$foo = activate_sitewide_plugin();
add_option_update_handler('foo', 'bar');
generate_random_password();
get_alloptions();
get_usernumposts(1);
is_main_blog();
is_taxonomy('foo');
is_term('foo');
is_wpmu_sitewide_plugin('foo');
remove_option_update_handler('foo', 'bar');
set_current_user(1);
validate_email('foo', false);
wp_shrink_dimensions(32, 32);
generate_random_password(10);
wp_shrink_dimensions(1000, 800, 200);
echo clean_url('http://example.com');
automatic_feed_links();
automatic_feed_links(false);
echo get_profile('first_name');
echo get_profile('first_name', 'admin');
is_site_admin();
is_site_admin('admin');
add_action('edit_category_form_pre', 'cb');
add_action('edit_link_category_form_pre', 'cb');
add_action('edit_category_form_fields', 'cb');
add_action('edit_link_category_form_fields', 'cb');
add_filter('signup_create_blog_meta', 'cb');
add_action('edit_tag_form', 'cb');

$foo = mu_options('bar');

gzip_compression();
$foo = wp_get_cookie_login();
remove_action('edit_category_form_pre', 'foo');
has_action('edit_category_form_pre', 'foo');

?>
-----
<?php

add_settings_field('foo', 'bar', 'baz', 'general');
add_settings_section('foo', 'bar', 'baz', 'general');
register_setting('general', 'foo');
unregister_setting('general', 'foo');

get_blog_list(1, 2);
get_user_option('foo', 1);
newblog_notify_siteadmin(1);
redirect_this_site();
update_posts_count();
update_user_status(1, 'foo', 2);

get_user_by('login', 'foo');

$foo = __return_false();
register_setting('foo', 'bar');
wp_generate_password(8);
wp_load_alloptions();
count_user_posts(1);
is_main_site();
taxonomy_exists('foo');
term_exists('foo');
is_network_only_plugin('foo');
unregister_setting('foo', 'bar');
wp_set_current_user(1);
is_email('foo');
wp_constrain_dimensions(32, 32, 128, 96);
wp_generate_password(10);
wp_constrain_dimensions(1000, 800, 200, 96);
echo esc_url('http://example.com');
add_theme_support('automatic-feed-links');
automatic_feed_links(false);
echo get_the_author_meta('first_name');
echo get_profile('first_name', 'admin');
is_super_admin();
is_site_admin('admin');
add_action('category_pre_edit_form', 'cb');
add_action('link_category_pre_edit_form', 'cb');
add_action('category_edit_form_fields', 'cb');
add_action('link_category_edit_form_fields', 'cb');
add_filter('signup_create_blog_meta', 'cb');
add_action('edit_tag_form', 'cb');

$foo = 'bar';

__return_false();
$foo = __return_false();
remove_action('category_pre_edit_form', 'foo');
has_action('category_pre_edit_form', 'foo');

?>
