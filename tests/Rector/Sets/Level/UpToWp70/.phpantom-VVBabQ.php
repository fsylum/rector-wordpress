<?php

// 0.71
convert_chars('foo');
comments_link();
current_user_can('level_8');

// 1.2
the_permalink();

// 1.5
add_action('retrieve_password', 'foo');
add_filter('mod_rewrite_rules', 'foo');

// 2.0
wp_create_user('foo', 'bar', 'baz');

// 2.1
get_the_author();
$foo = 0;
wp_get_post_categories(2);
wp_set_post_categories(2, ['foo', 'bar']);
get_bookmark(1);
get_option('foo');
wp_tiny_mce();
wp_get_archives(['type' => 'postbypost', 'limit' => 10]);
wp_link_pages(['before' => '<p>', 'after' => '</p>', 'nextpagelink' => 'next page', 'previouspagelink' => 'previous page']);
wp_list_authors(['optioncount' => true, 'exclude_admin' => false]);
bloginfo('url');
echo esc_url(get_post_comments_feed_link());

// 2.3
the_permalink_rss();

// 2.5
trackback_rdf();
wp_login('foo', 'bar');
xfn_check('foo', 'bar');
post_comments_feed_link('foo');
__return_false();
post_comments_feed_link('Comments RSS');
wp_clear_auth_cookie();
$foo = __return_false();
echo before_last_bar(translate('Draft|post status', 'my-plugin'));

// 2.7
discover_pingback_server_uri('foo');
wp_get_http_headers('foo');
get_comment(1, ARRAY_A);

// 2.8
add_filter('edit_tags_per_page', 'foo');
get_the_author_meta('display_name', 1);
get_the_author_meta('aim');
get_the_author_meta('description');
get_the_author_meta('email');
get_the_author_meta('first_name');
get_the_author_meta('icq');
get_the_author_meta('ID');
get_the_author_meta('last_name');
get_the_author_meta('login');
get_the_author_meta('msn');
get_the_author_meta('nickname');
get_the_author_meta('url');
get_the_author_meta('yim');
the_author_meta('aim');
the_author_meta('description');
the_author_meta('email');
the_author_meta('first_name');
the_author_meta('icq');
the_author_meta('ID');
the_author_meta('last_name');
the_author_meta('login');
the_author_meta('msn');
the_author_meta('nickname');
the_author_meta('url');
the_author_meta('yim');
_n('foo', 'bar', 1);
$foo = _n_noop('foo', 'bar', 'baz');
esc_attr('foo');
get_cat_name(1);
esc_js('foo');
echo esc_html($text);
echo wp_specialchars($text, ENT_QUOTES);
wp_unregister_sidebar_widget('foo');
wp_unregister_widget_control('foo');

// 3.0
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
add_filter('add_signup_meta', 'cb');
add_action('edit_tag_form', 'cb');
$foo = 'bar';

// 3.1
add_filter('post_tag_rewrite_rules', 'foobar');
update_blog_option(1, 'foo', 'bar');
update_blog_status(1, 'foo', 'bar');
$foo = __return_true();

// 3.2
foo();
$foo = clone(new StdClass);
wp_dashboard_quick_press();
__return_true();

// 3.3
echo get_boundary_post_rel_link('foo', 'bar', 'baz');
echo get_boundary_post_rel_link();
echo get_index_rel_link();
echo get_parent_post_rel_link('%title');
wp_media_insert_url_form('audio');
wp_media_insert_url_form('file');
wp_media_insert_url_form('image');
wp_media_insert_url_form('video');
wp_media_upload_handler();
wp_media_upload_handler();
wp_media_upload_handler();
wp_media_upload_handler();
$foo = new WP_Scripts;
$foo->print_extra_script('foo');
$foo = get_user_by('email', 'bar');
$foo = get_user_by('login', 'bar');
$foo = is_user_member_of_blog(get_current_user_id(), 1);
$foo = 'foo';
$media = true;
wp_editor($foo, 'bar', ['media_buttons' => false]);
wp_editor($foo, 'bar', ['media_buttons' => $media]);

// 3.4
remove_theme_support('custom-background');
add_theme_support('custom-background');
add_custom_background('my_head_cb');
add_theme_support('custom-header', ['wp-head-callback' => 'header_style', 'admin-head-callback' => 'admin_header_style']);
echo __('Are you sure you want to do this?');
remove_theme_support('custom-header');
clean_post_cache(1);
$foo = wp_get_theme();
$foo = __return_false();
$pages = [new WP_Post(new StdClass)];
update_post_cache($pages);

// 3.5
add_settings_field('foo', 'bar', 'baz', 'reading');
add_settings_section('foo', 'bar', 'baz', 'reading');
register_setting('reading', 'foo');
unregister_setting('reading', 'foo');
get_default_post_to_edit('page');
get_post(1, OBJECT, 'edit');
wp_constrain_dimensions(32, 32, 128, 96);
$wpdb = new wpdb;
$wpdb->has_cap('collation');
switch_to_blog(1);
wp_create_thumbnail('foo', 1);
$post = new WP_Post;
get_post(1);
get_post(1);
$foo = new Custom_Background;
$bar = ['bar'];
$baz = ['baz'];

// 3.6
size_format(1);
$wpdb = new wpdb;
esc_sql('foo');
esc_sql('bar');

// 3.7
foo();
$term = trim($term, "\"'\n\r ");
$transport = new \WP_Http_Streams();

// 3.8
wp_notify_postauthor(1);

// 3.9
foo();
$foo = 1;
$bar = 'bar';
$baz = WP_Network::get_instance(1);

// 4.0
delete_plugins(['foo']);
$bar = get_terms(['taxonomy' => 'category', 'fields' => 'ids', 'get' => 'all']);
define('FORCE_SSL_ADMIN', true);
$foo = FORCE_SSL_ADMIN;

// 4.1
$foo = new WP_Customize_Image_Control;
echo 'foo';

// 4.2
iframe_header('foo');
$foo = new WP_Customize_Widgets;
echo 'bar';

// 4.3
$foo = __return_empty_string();
$bar = __return_empty_string();
$baz = __return_empty_string();
$foo = format_for_editor('bar');
add_filter('format_for_editor', '__return_empty_string');
$foo = 'bar';

// 4.4
get_site_option('foo', 'bar');
get_wp_title_rss();
wp_title_rss();
force_ssl_admin();
$foo = get_permalink();
$bar = new WP_Widget_Recent_Comments;
foo();

// 4.5
_wp_post_revision_fields(['foo']);
$foo = __return_empty_string();
$bar = wp_get_current_user();
$foo = __return_false();
$query = new WP_Query();
$foo = __return_false();
$foo = 'foo';
$bar = 'bar';

// 4.6
install_search_form();
$foo = __return_empty_string();

// 4.7
unregister_setting('foo', 'bar');
get_query_template('paged');
$foo = 'bar';
$bar = preg_replace('%&\s*\{[^}]*(\}\s*;?|$)%', '', $foo);
(new WP_Roles)->for_site();
$baz = new WP_Roles;
$baz->for_site();
add_filter('site_details', '__return_empty_array');
$class = new WP_Customize_Manager;
$foo = 'bar';

// 4.8
get_category_parents(1, true, '-', 'foo');

// 4.9
term_description(1);
add_action('clean_site_cache', '__return_false');
$bar = new WP_User;
$bar->for_site(1);
(new WP_User)->for_site(2);

// 5.1
foo();

// 5.2
add_filter('login_headertext', '__return_empty_string');

// 5.3
$foo = 'bar';
wp_rel_callback(['foo', 'bar'], 'nofollow');

// 5.4
wp_get_user_request(1);

// 5.5
$foo = _wp_register_meta_args_allowed_list(['foo'], ['bar']);
$foo = add_allowed_options(['foo'], 'bar');
$foo = remove_allowed_options(['foo'], 'bar');
$foo = wp_check_comment_disallowed_list('foo', 'bar', 'baz', 'foo', 'bar', 'baz');
wp_filter_content_tags('foo');
$type = 'check';
$action = "wp_blacklist_{$type}";
add_action($action, 'cb');
add_filter('allowed_options', '__return_empty_array');

// 5.6
wp_slash('foo');

// 5.8
$foo = ['foo'];
$bar = ['bar'];
_excerpt_render_inner_blocks(['foo'], ['bar']);
_excerpt_render_inner_blocks($foo, $bar);

// 5.9
_load_remote_block_patterns();
wp_readonly( 'foo', true, false );
wp_get_duotone_filter_property(['foo', 'bar']);
$foo = \__return_empty_array();

// 6.0
$test = ['foo'];

// 6.1
$foo = __return_false();
$foo = 'foo';
$foo = ['foo'];
$test = ['foo'];

// 6.2
\wp_theme_has_theme_json();

// 6.3
$class = new WP_Metadata_Lazyloader;
$class->lazyload_meta_callback('foo', 0, '', false, 'comment');
$class->lazyload_meta_callback('foo', 0, '', false, 'term');
block_core_navigation_link_build_css_colors(['foo'], ['bar'], false);
wp_img_tag_add_loading_optimization_attrs('foo', 'bar');

// 6.4
wp_enqueue_embed_styles();
wp_enqueue_emoji_styles();
wp_enqueue_admin_bar_header_styles();
wp_enqueue_admin_bar_bump_styles();
wp_img_tag_add_loading_optimization_attrs('foo', 'bar');
$foo = \get_template_directory();
$bar = \get_stylesheet_directory();

// 6.5
$class1 = new Custom_Image_Header;
$class2 = new WP_Site_Icon;

wp_copy_parent_attachment_properties('foo', 1, 'custom-header');
wp_copy_parent_attachment_properties('foo', 1, 'site-icon');

// 6.6
$foo = $bar;
$foo = $bar;

// 6.7
wp_get_global_stylesheet();
wp_enqueue_global_styles();

if (current_user_can_for_site(1, 'edit_posts')) {
    echo 'foo';
}

(new WP_Interactivity_API)->print_router_markup();

// 6.8
add_action( 'set_transient', 'foo', 'bar', 10 );
add_action( 'set_site_transient', 'foo', 'bar', 10 );

// 6.9
wp_is_valid_utf8('foo');
wp_enqueue_img_auto_sizes_contain_css_fix();

// 7.0
wp_slash('foo');
block_core_shared_navigation_render_submenu_icon();
block_core_navigation_block_tree_has_block_type(['foo'], 'core/navigation');

?>
