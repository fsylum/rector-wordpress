<?php

use Fsylum\RectorWordPress\Rules\FuncCall\RenameFunctionToEchoRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(RenameFunctionToEchoRector::class, [
        'index_rel_link'      => 'get_index_rel_link',
        'start_post_rel_link' => 'get_boundary_post_rel_link',
    ]);
};
