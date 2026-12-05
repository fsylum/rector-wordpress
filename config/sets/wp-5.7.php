<?php

use Fsylum\RectorWordPress\Rules\FuncCall\HookCallbackReplacerRector;
use Fsylum\RectorWordPress\ValueObject\HookCallbackReplacement;
use Fsylum\RectorWordPress\ValueObject\HookType;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(HookCallbackReplacerRector::class, [
        new HookCallbackReplacement('wp_head', 'noindex', HookType::Filter, 'wp_robots', 'wp_robots_noindex'),
        new HookCallbackReplacement('wp_head', 'wp_no_robots', HookType::Filter, 'wp_robots', 'wp_robots_no_robots'),
    ]);

    /*
     * TODO: these are not handled currently
     *
     * FILTERS
     * - wp_get_default_privacy_policy_content
     *
     * FUNCTIONS
     * - noindex (called directly)
     * - wp_no_robots (called directly)
     * - wp_sensitive_page_meta
     *
     * METHODS
     * - WP_REST_Application_Passwords_Controller::do_permissions_check
     * - WP_REST_Themes_Controller::sanitize_theme_status
     */
};
