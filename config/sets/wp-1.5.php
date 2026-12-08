<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentValueReplacerRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentValueReplacement;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(ArgumentValueReplacerRector::class, [
        new FunctionArgumentValueReplacement('add_action', 0, 'retreive_password', 'retrieve_password'),
        new FunctionArgumentValueReplacement('add_filter', 0, 'rewrite_rules', 'mod_rewrite_rules'),
        new FunctionArgumentValueReplacement('has_action', 0, 'retreive_password', 'retrieve_password'),
        new FunctionArgumentValueReplacement('has_filter', 0, 'rewrite_rules', 'mod_rewrite_rules'),
        new FunctionArgumentValueReplacement('remove_action', 0, 'retreive_password', 'retrieve_password'),
        new FunctionArgumentValueReplacement('remove_filter', 0, 'rewrite_rules', 'mod_rewrite_rules'),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallArgRector::class, [
        new RemoveFuncCallArg('comments_link', 1),
    ]);

    /*
     * TODO: these are not handled currently
     *
     * ARGUMENTS
     * - the_author:2
     *
     * FILES
     * - my-hacks.php
     *
     * FUNCTIONS
     * - get_postdata
     * - start_wp
     */
};
