<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentValueReplacerRector;
use Fsylum\RectorWordPress\Rules\MethodCall\ArgumentValueReplacerRector as MethodArgumentValueReplacerRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentValueReplacement;
use Fsylum\RectorWordPress\ValueObject\MethodArgumentValueReplacement;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        'create_user' => 'wp_create_user',
    ]);

    $rectorConfig->ruleWithConfiguration(ArgumentValueReplacerRector::class, [
        new FunctionArgumentValueReplacement('current_user_can', 0, '{level}', 'level_{level}'),
        new FunctionArgumentValueReplacement('user_can', 1, '{level}', 'level_{level}'),
        new FunctionArgumentValueReplacement('author_can', 1, '{level}', 'level_{level}'),
        new FunctionArgumentValueReplacement('current_user_can_for_site', 1, '{level}', 'level_{level}'),
        new FunctionArgumentValueReplacement('user_can_for_site', 2, '{level}', 'level_{level}'),
    ]);

    $rectorConfig->ruleWithConfiguration(MethodArgumentValueReplacerRector::class, [
        new MethodArgumentValueReplacement('WP_User', 'has_cap', 0, '{level}', 'level_{level}'),
    ]);

    /*
     * TODO: these are not handled currently
     *
     * ARGUMENTS
     * - wp_upload_bits:2
     *
     * FUNCTIONS
     * - next_post
     * - previous_post
     * - user_can_create_draft
     * - user_can_create_post
     * - user_can_delete_post
     * - user_can_delete_post_comments
     * - user_can_edit_post
     * - user_can_edit_post_comments
     * - user_can_edit_post_date
     * - user_can_edit_user
     * - user_can_set_post_date
     */
};
