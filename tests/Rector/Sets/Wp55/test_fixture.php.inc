<?php

$foo = _wp_register_meta_args_whitelist(['foo'], ['bar']);
$foo = add_option_whitelist(['foo'], 'bar');
$foo = remove_option_whitelist(['foo'], 'bar');
$foo = wp_blacklist_check('foo', 'bar', 'baz', 'foo', 'bar', 'baz');
wp_make_content_images_responsive('foo');

$type = 'check';
$action = "wp_blacklist_{$type}";

add_action($action, 'cb');
add_filter('whitelist_options', '__return_empty_array');

$words = get_option('blacklist_keys');
update_option('comment_whitelist', 1);
add_option('blacklist_keys', '');
delete_option('blacklist_keys');
$key = 'comment_whitelist';
$approved = get_option($key);

class My_Search_Handler extends WP_REST_Post_Search_Handler
{
    public function route($post)
    {
        return $this->detect_rest_item_route($post);
    }
}

class My_Overriding_Search_Handler extends WP_REST_Post_Search_Handler
{
    protected function detect_rest_item_route($post)
    {
        return '/custom';
    }

    public function route($post)
    {
        return $this->detect_rest_item_route($post);
    }
}

remove_action('wp_blacklist_check', 'foo');
has_filter('whitelist_options', 'foo');

?>
-----
<?php

$foo = _wp_register_meta_args_allowed_list(['foo'], ['bar']);
$foo = add_allowed_options(['foo'], 'bar');
$foo = remove_allowed_options(['foo'], 'bar');
$foo = wp_check_comment_disallowed_list('foo', 'bar', 'baz', 'foo', 'bar', 'baz');
wp_filter_content_tags('foo');

$type = 'check';
$action = "wp_blacklist_{$type}";

add_action($action, 'cb');
add_filter('allowed_options', '__return_empty_array');

$words = get_option('disallowed_keys');
update_option('comment_previously_approved', 1);
add_option('disallowed_keys', '');
delete_option('blacklist_keys');
$key = 'comment_whitelist';
$approved = get_option($key);

class My_Search_Handler extends WP_REST_Post_Search_Handler
{
    public function route($post)
    {
        return rest_get_route_for_post($post);
    }
}

class My_Overriding_Search_Handler extends WP_REST_Post_Search_Handler
{
    protected function detect_rest_item_route($post)
    {
        return '/custom';
    }

    public function route($post)
    {
        return $this->detect_rest_item_route($post);
    }
}

remove_action('wp_check_comment_disallowed_list', 'foo');
has_filter('allowed_options', 'foo');

?>
