<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentValueReplacerRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentValueReplacement;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(ArgumentValueReplacerRector::class, [
        new FunctionArgumentValueReplacement('add_filter', 0, 'user_erasure_complete_email_headers', 'user_erasure_fulfillment_email_headers'),
        new FunctionArgumentValueReplacement('add_filter', 0, 'user_erasure_complete_email_subject', 'user_erasure_fulfillment_email_subject'),
        new FunctionArgumentValueReplacement('has_filter', 0, 'user_erasure_complete_email_headers', 'user_erasure_fulfillment_email_headers'),
        new FunctionArgumentValueReplacement('has_filter', 0, 'user_erasure_complete_email_subject', 'user_erasure_fulfillment_email_subject'),
        new FunctionArgumentValueReplacement('remove_filter', 0, 'user_erasure_complete_email_headers', 'user_erasure_fulfillment_email_headers'),
        new FunctionArgumentValueReplacement('remove_filter', 0, 'user_erasure_complete_email_subject', 'user_erasure_fulfillment_email_subject'),
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        '_excerpt_render_inner_columns_blocks' => '_excerpt_render_inner_blocks',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * FILTERS
     * - allowed_block_types
     * - block_categories
     * - block_editor_preload_paths
     * - block_editor_settings
     * - user_confirmed_action_email_content
     */
};
