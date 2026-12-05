<?php

use Fsylum\RectorWordPress\Rules\FuncCall\TaxonomyArgumentToArgsRector;
use Fsylum\RectorWordPress\Rules\MethodCall\MethodCallToFuncCallRector;
use Fsylum\RectorWordPress\ValueObject\MethodCallToFuncCall;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(MethodCallToFuncCallRector::class, [
        new MethodCallToFuncCall('WP_REST_Meta_Fields', 'default_additional_properties_to_false', 'rest_default_additional_properties_to_false'),
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        'addslashes_strings_only' => 'wp_slash',
        'wp_slash_strings_only'   => 'wp_slash',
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
     * - wp_ajax_health_check_dotorg_communication
     * - wp_ajax_health_check_background_updates
     * - wp_ajax_health_check_loopback_requests
     * - wp_ajax_health_check_get_sizes
     *
     * METHODS
     * - WP_REST_Meta_Fields::register_field
     */
};
