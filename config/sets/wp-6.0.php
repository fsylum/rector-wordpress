<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ReturnFirstArgumentRector;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallRector::class, [
        'wp_add_iframed_editor_assets_html',
    ]);

    $rectorConfig->ruleWithConfiguration(ReturnFirstArgumentRector::class, [
        '_filter_query_attachment_filenames',
        'image_attachment_fields_to_save',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * FUNCTIONS
     * - _filter_query_attachment_filenames (as a posts_clauses callback)
     * - the_meta
     * - wp_skip_border_serialization
     * - wp_skip_dimensions_serialization
     * - wp_skip_spacing_serialization
     *
     * METHODS
     * - WP_Theme_JSON::should_override_preset
     *
     * PROPERTIES
     * - PHPMailer::$SingleTo
     */
};
