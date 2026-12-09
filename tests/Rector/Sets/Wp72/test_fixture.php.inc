<?php

$slug = _truncate_post_slug('foo', 191);
wp_start_cross_origin_isolation_output_buffer();
$html = wp_add_crossorigin_attributes('<img src="foo">');
compression_test();
script_concat_settings();
_print_scripts();
_print_styles();
wp_register_tinymce_scripts($scripts, true);
wp_register_tinymce_scripts($scripts);

$renderer = new WP_Sitemaps_Renderer();
$url = $renderer->get_sitemap_stylesheet_url();
$index_url = $renderer->get_sitemap_index_stylesheet_url();

$stylesheet = new WP_Sitemaps_Stylesheet();
$xsl = $stylesheet->get_sitemap_stylesheet();
$index_xsl = $stylesheet->get_sitemap_index_stylesheet();
$css = $stylesheet->get_stylesheet_css();

class My_Run_Controller extends WP_REST_Abilities_V1_Run_Controller
{
    public function prepare($input, $request)
    {
        return $this->sanitize_input_for_ability($input, $request);
    }
}

?>
-----
<?php

$slug = wp_truncate_slug('foo', 191);
wp_send_document_isolation_policy_header();
$html = '<img src="foo">';
script_concat_settings();
wp_register_tinymce_scripts($scripts);
wp_register_tinymce_scripts($scripts);

$renderer = new WP_Sitemaps_Renderer();
$url = __return_empty_string();
$index_url = __return_empty_string();

$stylesheet = new WP_Sitemaps_Stylesheet();
$xsl = __return_empty_string();
$index_xsl = __return_empty_string();
$css = __return_empty_string();

class My_Run_Controller extends WP_REST_Abilities_V1_Run_Controller
{
    public function prepare($input, $request)
    {
        return $input;
    }
}

?>
