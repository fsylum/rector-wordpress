<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentsToArrayRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentsToArray;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(ArgumentsToArrayRector::class, [
        new FunctionArgumentsToArray(
            'get_archives',
            'wp_get_archives',
            ['type', 'limit', 'format', 'before', 'after', 'show_post_count']
        ),
        new FunctionArgumentsToArray(
            'link_pages',
            'wp_link_pages',
            ['before', 'after', 'next_or_number', 'nextpagelink', 'previouspagelink', 'pagelink', 'more_file'],
            ['before' => '<br />', 'after' => '<br />', 'nextpagelink' => 'next page', 'previouspagelink' => 'previous page'],
            ['more_file']
        ),
    ]);
};
