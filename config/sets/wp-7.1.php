<?php

use Fsylum\RectorWordPress\Rules\MethodCall\MethodCallToFuncCallRector;
use Fsylum\RectorWordPress\ValueObject\MethodCallToFuncCall;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallRector;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(MethodCallToFuncCallRector::class, [
        new MethodCallToFuncCall('WP_HTML_Open_Elements', 'has_element_in_select_scope', '__return_false'),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallRector::class, [
        'delete_users_add_js',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        '_wp_has_noncharacters_fallback' => 'wp_has_noncharacters',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * CONSTANTS
     * - WP_HTML_Processor_State::INSERTION_MODE_IN_SELECT
     * - WP_HTML_Processor_State::INSERTION_MODE_IN_SELECT_IN_TABLE
     */
};
