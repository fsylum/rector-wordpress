<?php

use Fsylum\RectorWordPress\Rules\FuncCall\TaxonomyArgumentToArgsRector;
use Fsylum\RectorWordPress\Rules\MethodCall\MethodCallToFuncCallRector;
use Fsylum\RectorWordPress\ValueObject\MethodCallToFuncCall;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(MethodCallToFuncCallRector::class, [
        new MethodCallToFuncCall('WP_REST_Meta_Fields', 'default_additional_properties_to_false', 'rest_default_additional_properties_to_false'),
    ]);

    $rectorConfig->ruleWithConfiguration(TaxonomyArgumentToArgsRector::class, [
        'wp_count_terms',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * FILES
     * - wp-includes/class-wp-feed-cache.php
     *
     * FUNCTIONS
     * - addslashes_strings_only (leaves arrays unslashed; wp_slash() slashes them)
     * - wp_ajax_health_check_dotorg_communication
     * - wp_ajax_health_check_background_updates
     * - wp_ajax_health_check_loopback_requests
     * - wp_ajax_health_check_get_sizes
     * - wp_slash_strings_only (slashes object properties; wp_slash() does not)
     *
     * METHODS
     * - WP_Debug_Data::get_sizes
     * - WP_REST_Meta_Fields::register_field
     */
};
