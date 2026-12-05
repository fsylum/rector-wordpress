<?php

use Fsylum\RectorWordPress\Rules\FuncCall\RenameFunctionWithArgumentsRector;
use Fsylum\RectorWordPress\ValueObject\FunctionRenameWithArguments;
use PhpParser\Node\Scalar\String_;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallRector;
use Rector\Renaming\Rector\Name\RenameClassRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallRector::class, [
        'the_attachment_links',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'WP_HTTP_Fsockopen' => 'WP_Http_Streams',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionWithArgumentsRector::class, [
        new FunctionRenameWithArguments('_search_terms_tidy', 'trim', [new String_("\"'\n\r ", ['kind' => String_::KIND_DOUBLE_QUOTED])]),
    ]);

    /*
     * TODO: these are not handled currently
     *
     * ACTIONS
     * - dbx_post_advanced
     *
     * FUNCTIONS
     * - get_blogaddress_by_domain
     * - wp_update_core
     * - wp_update_plugin
     * - wp_update_theme
     */
};
