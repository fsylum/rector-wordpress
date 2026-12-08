<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentValueReplacerRector;
use Fsylum\RectorWordPress\Rules\MethodCall\MethodCallToFuncCallRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentValueReplacement;
use Fsylum\RectorWordPress\ValueObject\MethodCallToFuncCall;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallRector;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(ArgumentValueReplacerRector::class, [
        new FunctionArgumentValueReplacement('add_action', 0, 'wp_blacklist_check', 'wp_check_comment_disallowed_list'),
        new FunctionArgumentValueReplacement('add_filter', 0, 'whitelist_options', 'allowed_options'),
        new FunctionArgumentValueReplacement('add_option', 0, 'blacklist_keys', 'disallowed_keys'),
        new FunctionArgumentValueReplacement('add_option', 0, 'comment_whitelist', 'comment_previously_approved'),
        new FunctionArgumentValueReplacement('get_option', 0, 'blacklist_keys', 'disallowed_keys'),
        new FunctionArgumentValueReplacement('get_option', 0, 'comment_whitelist', 'comment_previously_approved'),
        new FunctionArgumentValueReplacement('has_action', 0, 'wp_blacklist_check', 'wp_check_comment_disallowed_list'),
        new FunctionArgumentValueReplacement('has_filter', 0, 'whitelist_options', 'allowed_options'),
        new FunctionArgumentValueReplacement('remove_action', 0, 'wp_blacklist_check', 'wp_check_comment_disallowed_list'),
        new FunctionArgumentValueReplacement('remove_filter', 0, 'whitelist_options', 'allowed_options'),
        new FunctionArgumentValueReplacement('update_option', 0, 'blacklist_keys', 'disallowed_keys'),
        new FunctionArgumentValueReplacement('update_option', 0, 'comment_whitelist', 'comment_previously_approved'),
    ]);

    $rectorConfig->ruleWithConfiguration(MethodCallToFuncCallRector::class, [
        new MethodCallToFuncCall('WP_REST_Post_Search_Handler', 'detect_rest_item_route', 'rest_get_route_for_post'),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallRector::class, [
        'wp_unregister_GLOBALS',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        '_wp_register_meta_args_whitelist'  => '_wp_register_meta_args_allowed_list',
        'add_option_whitelist'              => 'add_allowed_options',
        'remove_option_whitelist'           => 'remove_allowed_options',
        'wp_blacklist_check'                => 'wp_check_comment_disallowed_list',
        'wp_make_content_images_responsive' => 'wp_filter_content_tags',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * CONSTANTS
     * - WP_ENVIRONMENT_TYPES
     *
     * FILES
     * - wp-includes/class-phpmailer.php
     * - wp-includes/class-smtp.php
     *
     * METHODS
     * - WP_Community_Events::format_event_data_time
     *
     * PROPERTIES
     * - PHPMailer\PHPMailer\PHPMailer::$SingleTo (deprecated by the bundled PHPMailer 6.0, shipped in WP 5.5)
     */
};
