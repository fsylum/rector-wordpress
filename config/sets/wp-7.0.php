<?php

use Fsylum\RectorWordPress\Rules\FuncCall\RenameFunctionWithArgumentsRector;
use Fsylum\RectorWordPress\ValueObject\FunctionRenameWithArguments;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        'addslashes_gpc'                                    => 'wp_slash',
        'block_core_navigation_link_render_submenu_icon'    => 'block_core_shared_navigation_render_submenu_icon',
        'block_core_navigation_submenu_render_submenu_icon' => 'block_core_shared_navigation_render_submenu_icon',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionWithArgumentsRector::class, [
        new FunctionRenameWithArguments(
            'block_core_navigation_block_contains_core_navigation',
            'block_core_navigation_block_tree_has_block_type',
            ['core/navigation']
        ),
    ]);

    /*
     * TODO: these are not handled currently
     *
     * FUNCTIONS
     * - block_core_navigation_link_build_css_font_sizes
     * - wp_sanitize_script_attributes (returns attributes; its replacements return a whole <script> tag)
     */
};
