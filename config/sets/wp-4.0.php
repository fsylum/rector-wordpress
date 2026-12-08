<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ParameterAdderRector;
use Fsylum\RectorWordPress\ValueObject\FunctionParameterAdder;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallArgRector::class, [
        new RemoveFuncCallArg('delete_plugins', 1),
    ]);

    $rectorConfig->ruleWithConfiguration(ParameterAdderRector::class, [
        new FunctionParameterAdder('get_all_category_ids', 0, 'category'),
        new FunctionParameterAdder('get_all_category_ids', 1, [
            'fields' => 'ids',
            'get'    => 'all',
        ]),
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        'get_all_category_ids' => 'get_terms',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * CONSTANTS
     * - FORCE_SSL_LOGIN (defining FORCE_SSL_ADMIN as false turns admin SSL off; FORCE_SSL_LOGIN as false did not)
     * - WPLANG
     *
     * FUNCTIONS
     * - like_escape
     * - url_is_accessable_via_ssl
     */
};
