<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentValueReplacerRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentValueReplacement;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(ArgumentValueReplacerRector::class, [
        new FunctionArgumentValueReplacement('add_action', 0, 'setted_site_transient', 'set_site_transient'),
        new FunctionArgumentValueReplacement('add_action', 0, 'setted_transient', 'set_transient'),
        new FunctionArgumentValueReplacement('has_action', 0, 'setted_site_transient', 'set_site_transient'),
        new FunctionArgumentValueReplacement('has_action', 0, 'setted_transient', 'set_transient'),
        new FunctionArgumentValueReplacement('remove_action', 0, 'setted_site_transient', 'set_site_transient'),
        new FunctionArgumentValueReplacement('remove_action', 0, 'setted_transient', 'set_transient'),
    ]);

    /*
     * TODO: these are not handled currently
     *
     * FUNCTIONS
     * - wp_add_editor_classic_theme_styles
     *
     * PROPERTIES
     * - WP_HTML_Processor_State::$context_node
     */
};
