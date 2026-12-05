<?php

use Fsylum\RectorWordPress\Rules\FuncCall\RenameFunctionWithArgumentsRector;
use Fsylum\RectorWordPress\ValueObject\FunctionRenameWithArguments;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(RenameFunctionWithArgumentsRector::class, [
        new FunctionRenameWithArguments(
            'block_core_navigation_block_contains_core_navigation',
            'block_core_navigation_block_tree_has_block_type',
            ['core/navigation']
        ),
        new FunctionRenameWithArguments('automatic_feed_links', 'add_theme_support', ['automatic-feed-links'], argumentCount: 0),
        new FunctionRenameWithArguments('wp_specialchars', 'esc_html', [], argumentCount: 1),
    ]);
};
