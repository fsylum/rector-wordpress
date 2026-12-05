<?php

use Fsylum\RectorWordPress\Rules\FuncCall\HookCallbackReplacerRector;
use Fsylum\RectorWordPress\ValueObject\HookCallbackReplacement;
use Fsylum\RectorWordPress\ValueObject\HookType;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(HookCallbackReplacerRector::class, [
        new HookCallbackReplacement('wp_head', 'noindex', HookType::Filter, 'wp_robots', 'wp_robots_noindex'),
        new HookCallbackReplacement('old_head', 'old_callback', HookType::Action, 'new_head', 'new_callback', 9),
    ]);
};
