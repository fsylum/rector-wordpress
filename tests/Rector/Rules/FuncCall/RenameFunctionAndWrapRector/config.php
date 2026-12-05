<?php

use Fsylum\RectorWordPress\Rules\FuncCall\RenameFunctionAndWrapRector;
use Fsylum\RectorWordPress\ValueObject\FunctionRenameAndWrap;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(RenameFunctionAndWrapRector::class, [
        new FunctionRenameAndWrap('comments_rss', 'get_post_comments_feed_link', 'esc_url'),
        new FunctionRenameAndWrap('translate_with_context', 'translate', 'before_last_bar'),
    ]);
};
