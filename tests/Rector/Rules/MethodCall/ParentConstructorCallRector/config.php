<?php

use Fsylum\RectorWordPress\Rules\MethodCall\ParentConstructorCallRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(ParentConstructorCallRector::class, [
        'WP_Widget',
        'WP_Widget_Factory',
    ]);
};
