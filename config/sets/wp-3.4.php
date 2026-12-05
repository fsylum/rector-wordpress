<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentsToArrayRector;
use Fsylum\RectorWordPress\Rules\FuncCall\ParameterAdderRector;
use Fsylum\RectorWordPress\Rules\FuncCall\RenameFunctionWithArgumentsRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentsToArray;
use Fsylum\RectorWordPress\ValueObject\FunctionParameterAdder;
use Fsylum\RectorWordPress\ValueObject\FunctionRenameWithArguments;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(ArgumentsToArrayRector::class, [
        new FunctionArgumentsToArray(
            'add_custom_image_header',
            'add_theme_support',
            ['wp-head-callback', 'admin-head-callback', 'admin-preview-callback'],
            leadingArguments: ['custom-header']
        ),
    ]);

    $rectorConfig->ruleWithConfiguration(ParameterAdderRector::class, [
        new FunctionParameterAdder('remove_custom_background', 0, 'custom-background'),
        new FunctionParameterAdder('remove_custom_image_header', 0, 'custom-header'),
        new FunctionParameterAdder('wp_explain_nonce', 0, 'Are you sure you want to do this?'),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallArgRector::class, [
        new RemoveFuncCallArg('debug_fopen', 0),
        new RemoveFuncCallArg('debug_fopen', 1),
        new RemoveFuncCallArg('wp_explain_nonce', 0),
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        'clean_page_cache'           => 'clean_post_cache',
        'current_theme_info'         => 'wp_get_theme',
        'debug_fopen'                => '__return_false',
        'remove_custom_background'   => 'remove_theme_support',
        'remove_custom_image_header' => 'remove_theme_support',
        'update_page_cache'          => 'update_post_cache',
        'wp_explain_nonce'           => '__',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionWithArgumentsRector::class, [
        new FunctionRenameWithArguments('add_custom_background', 'add_theme_support', ['custom-background'], argumentCount: 0),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallRector::class, [
        'debug_fclose',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * FUNCTIONS
     * - add_custom_background (with arguments)
     * - clean_pre
     * - debug_fwrite
     * - display_theme
     * - get_allowed_themes
     * - get_broken_themes
     * - get_current_theme
     * - get_site_allowed_themes
     * - get_theme
     * - get_theme_data
     * - get_themes
     * - logIO
     * - wpmu_get_blog_allowedthemes
     *
     * PROPERTIES
     * - WP_Scripts::$concat_version
     * - WP_Styles::$concat_version
     */
};
