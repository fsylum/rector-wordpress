<?php

use Fsylum\RectorWordPress\Rules\FuncCall\TaxonomyArgumentToArgsRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(TaxonomyArgumentToArgsRector::class, [
        'get_terms',
        'wp_count_terms',
    ]);
};
