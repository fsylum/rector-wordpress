<?php

wp_oembed_add_host_js();
remove_action('wp_head', 'wp_oembed_add_host_js');
_load_remote_block_patterns('foo');
readonly( 'foo', true, false );
wp_render_duotone_filter_preset(['foo', 'bar']);
$foo = WP_Theme_JSON_Resolver::get_fields_to_translate();

?>
-----
<?php

remove_action('wp_head', 'wp_oembed_add_host_js');
_load_remote_block_patterns('foo');
wp_readonly( 'foo', true, false );
wp_get_duotone_filter_property(['foo', 'bar']);
$foo = \__return_empty_array();

?>
