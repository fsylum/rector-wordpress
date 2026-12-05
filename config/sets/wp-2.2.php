<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentValueReplacerRector;
use Fsylum\RectorWordPress\Rules\FuncCall\RenameFunctionAndWrapRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentValueReplacement;
use Fsylum\RectorWordPress\ValueObject\FunctionRenameAndWrap;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(ArgumentValueReplacerRector::class, [
        new FunctionArgumentValueReplacement('bloginfo', 0, 'home', 'url'),
        new FunctionArgumentValueReplacement('bloginfo', 0, 'siteurl', 'url'),
        new FunctionArgumentValueReplacement('get_bloginfo', 0, 'home', 'url'),
        new FunctionArgumentValueReplacement('get_bloginfo', 0, 'siteurl', 'url'),
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionAndWrapRector::class, [
        new FunctionRenameAndWrap('comments_rss', 'get_post_comments_feed_link', 'esc_url'),
    ]);

    /*
     * TODO: these are not handled currently
     *
     * ARGUMENTS
     * - bloginfo:1 ('text_direction')
     * - get_bloginfo:1 ('text_direction')
     */
};
