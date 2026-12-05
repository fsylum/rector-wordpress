<?php

use Fsylum\RectorWordPress\Rules\MethodCall\ArgumentValueReplacerRector;
use Fsylum\RectorWordPress\ValueObject\MethodArgumentValueReplacement;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(ArgumentValueReplacerRector::class, [
        new MethodArgumentValueReplacement('WP_User', 'has_cap', 0, '{level}', 'level_{level}'),
        new MethodArgumentValueReplacement('WP_Query', 'get', 0, 'old_var', 'new_var'),
    ]);
};
