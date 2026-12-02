<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentValueReplacerRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentValueReplacement;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(ArgumentValueReplacerRector::class, [
        new FunctionArgumentValueReplacement('add_filter', 0, 'login_headertitle', 'login_headertext'),
    ]);
};
