<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ReturnFirstArgumentRector as FuncReturnFirstArgumentRector;
use Fsylum\RectorWordPress\Rules\MethodCall\MethodCallToFuncCallRector;
use Fsylum\RectorWordPress\Rules\MethodCall\ReturnFirstArgumentRector as MethodReturnFirstArgumentRector;
use Fsylum\RectorWordPress\ValueObject\MethodCallToFuncCall;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(FuncReturnFirstArgumentRector::class, [
        'wp_add_crossorigin_attributes',
    ]);

    $rectorConfig->ruleWithConfiguration(MethodCallToFuncCallRector::class, [
        new MethodCallToFuncCall('WP_Sitemaps_Renderer', 'get_sitemap_index_stylesheet_url', '__return_empty_string'),
        new MethodCallToFuncCall('WP_Sitemaps_Renderer', 'get_sitemap_stylesheet_url', '__return_empty_string'),
        new MethodCallToFuncCall('WP_Sitemaps_Stylesheet', 'get_sitemap_index_stylesheet', '__return_empty_string'),
        new MethodCallToFuncCall('WP_Sitemaps_Stylesheet', 'get_sitemap_stylesheet', '__return_empty_string'),
        new MethodCallToFuncCall('WP_Sitemaps_Stylesheet', 'get_stylesheet_css', '__return_empty_string'),
    ]);

    $rectorConfig->ruleWithConfiguration(MethodReturnFirstArgumentRector::class, [
        'sanitize_input_for_ability' => 'WP_REST_Abilities_V1_Run_Controller',
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallArgRector::class, [
        new RemoveFuncCallArg('wp_register_tinymce_scripts', 1),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallRector::class, [
        '_print_scripts',
        '_print_styles',
        'compression_test',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        '_truncate_post_slug'                           => 'wp_truncate_slug',
        'wp_start_cross_origin_isolation_output_buffer' => 'wp_send_document_isolation_policy_header',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * CLASSES
     * - WP_Sitemaps_Stylesheet
     *
     * FILES
     * - wp-admin/includes/noop.php
     * - wp-admin/load-scripts.php
     * - wp-admin/load-styles.php
     * - wp-includes/php-ai-client/src/Files/DTO/File.php (local file path passed to File::__construct)
     * - wp-includes/sitemaps/class-wp-sitemaps-stylesheet.php
     *
     * FILTERS
     * - print_admin_styles
     * - print_footer_scripts
     * - print_head_scripts
     * - print_late_styles
     * - wp_sitemaps_stylesheet_content
     * - wp_sitemaps_stylesheet_css
     * - wp_sitemaps_stylesheet_index_content
     * - wp_sitemaps_stylesheet_index_url
     * - wp_sitemaps_stylesheet_url
     *
     * FUNCTIONS
     * - script_concat_settings (sets globals)
     * - wp_ajax_wp_compression_test (dies)
     * - wp_kses_html_error
     *
     * METHODS
     * - PHPMailer\PHPMailer\PHPMailer::parseAddresses (deprecated by the bundled PHPMailer 7.2.0, shipped in WP 7.2)
     * - WP_Block_Parser::next_token
     * - WP_Dependencies::get_etag
     * - WP_Scripts::in_default_dir
     * - WP_Sitemaps_Stylesheet::render_stylesheet (exits)
     * - WP_Styles::in_default_dir
     *
     * PROPERTIES
     * - WP_Scripts::$concat
     * - WP_Scripts::$default_dirs
     * - WP_Scripts::$do_concat
     * - WP_Scripts::$ext_handles
     * - WP_Scripts::$ext_version
     * - WP_Scripts::$print_code
     * - WP_Scripts::$print_html
     * - WP_Sitemaps_Renderer::$stylesheet
     * - WP_Sitemaps_Renderer::$stylesheet_index
     * - WP_Styles::$concat
     * - WP_Styles::$default_dirs
     * - WP_Styles::$do_concat
     * - WP_Styles::$print_code
     * - WP_Styles::$print_html
     * - WP_Textdomain_Registry::$domains_with_translations
     */
};
