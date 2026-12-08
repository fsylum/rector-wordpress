<?php

use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallArgRector::class, [
        new RemoveFuncCallArg('_wp_can_use_pcre_u', 0),
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        'seems_utf8' => 'wp_is_valid_utf8',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * ARGUMENTS
     * - wp_script_add_data:2 / wp_style_add_data:2 / WP_Dependencies::add_data:2 ('conditional')
     *
     * FUNCTIONS
     * - utf8_decode (core polyfill of the PHP function; see Rector's Php82 set)
     * - utf8_encode (core polyfill of the PHP function; see Rector's Php82 set)
     * - wp_print_auto_sizes_contain_css_fix (called directly)
     */
};
