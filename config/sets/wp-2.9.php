<?php

use Fsylum\RectorWordPress\Rules\FuncCall\RenameFunctionAndWrapRector;
use Fsylum\RectorWordPress\ValueObject\FunctionRenameAndWrap;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RenameFunctionAndWrapRector::class, [
        new FunctionRenameAndWrap('_c', 'translate', 'before_last_bar'),
        new FunctionRenameAndWrap('_nc', '_n', 'before_last_bar'),
        new FunctionRenameAndWrap('translate_with_context', 'translate', 'before_last_bar'),
    ]);

    /*
     * TODO: these are not handled currently
     *
     * FUNCTIONS
     * - get_real_file_to_edit
     * - make_url_footnote
     * - the_content_rss
     */
};
