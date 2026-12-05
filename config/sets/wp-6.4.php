<?php

use Fsylum\RectorWordPress\Rules\ConstFetch\ConstToFuncCallRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(ConstToFuncCallRector::class, [
        'STYLESHEETPATH' => 'get_stylesheet_directory',
        'TEMPLATEPATH'   => 'get_template_directory',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        'wp_img_tag_add_decoding_attr' => 'wp_img_tag_add_loading_optimization_attrs',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * CLASSES
     * - WP_Http_Curl
     * - WP_Http_Streams
     *
     * FILTERS
     * - http_api_transports
     * - pre_wp_update_https_detection_errors
     *
     * FUNCTIONS
     * - _admin_bar_bump_cb (called directly)
     * - _inject_theme_attribute_in_block_template_content
     * - _remove_theme_attribute_in_block_template_content
     * - _wp_theme_json_webfonts_handler
     * - print_embed_styles (called directly)
     * - print_emoji_styles (called directly)
     * - the_block_template_skip_link (called directly)
     * - wp_admin_bar_header (called directly)
     * - wp_update_https_detection_errors
     *
     * METHODS
     * - WP_Http::_get_first_available_transport
     */
};
