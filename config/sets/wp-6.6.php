<?php

use Fsylum\RectorWordPress\Rules\FuncCall\HookCallbackReplacerRector;
use Fsylum\RectorWordPress\Rules\FuncCall\ReturnFirstArgumentRector;
use Fsylum\RectorWordPress\ValueObject\HookCallbackReplacement;
use Fsylum\RectorWordPress\ValueObject\HookType;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(HookCallbackReplacerRector::class, [
        new HookCallbackReplacement('pre_render_block', 'wp_render_elements_support_styles', HookType::Filter, 'render_block_data', 'wp_render_elements_support_styles'),
    ]);

    $rectorConfig->ruleWithConfiguration(ReturnFirstArgumentRector::class, [
        'wp_interactivity_process_directives_of_interactive_blocks',
        'wp_render_elements_support',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * ARGUMENTS
     * - wp_get_typography_font_size_value:2 (boolean instead of settings array)
     *
     * METHODS
     * - WP_Theme_JSON::set_spacing_sizes
     */
};
