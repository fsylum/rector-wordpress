<?php

use Fsylum\RectorWordPress\Rules\MethodCall\RemoveMethodCallRector;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;
use Rector\Transform\Rector\StaticCall\StaticCallToFuncCallRector;
use Rector\Transform\ValueObject\StaticCallToFuncCall;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallArgRector::class, [
        new RemoveFuncCallArg('get_site_option', 2),
        new RemoveFuncCallArg('get_wp_title_rss', 0),
        new RemoveFuncCallArg('wp_title_rss', 0),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveMethodCallRector::class, [
        '_update_option'     => 'WP_Customize_Setting',
        '_update_theme_mod'  => 'WP_Customize_Setting',
        'flush_widget_cache' => 'WP_Widget_Recent_Comments',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        'force_ssl_login' => 'force_ssl_admin',
        'post_permalink'  => 'get_permalink',
    ]);

    $rectorConfig->ruleWithConfiguration(StaticCallToFuncCallRector::class, [
        new StaticCallToFuncCall('WP_Http', 'parse_url', 'wp_parse_url'),
    ]);

    /*
     * TODO: these are not handled currently
     *
     * ARGUMENTS
     * - WP_Users_List_Table::single_row:3 (unused, but $numposts follows it)
     *
     * FUNCTIONS
     * - create_empty_blog
     * - get_admin_users_for_domain
     * - wp_get_http
     */
};
