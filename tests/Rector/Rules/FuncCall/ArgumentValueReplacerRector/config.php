<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentValueReplacerRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentValueReplacement;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(ArgumentValueReplacerRector::class, [
        new FunctionArgumentValueReplacement('add_filter', 0, 'whitelist_options', 'allowed_options'),
        new FunctionArgumentValueReplacement('add_settings_field', 3, 'misc', 'general'),
        new FunctionArgumentValueReplacement('htmlspecialchars', 2, 'latin1', 'UTF-8'),
        new FunctionArgumentValueReplacement('current_user_can', 0, '{level}', 'level_{level}'),
    ]);
};
