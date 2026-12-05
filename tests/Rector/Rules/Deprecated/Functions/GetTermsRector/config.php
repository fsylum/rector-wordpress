<?php

use Fsylum\RectorWordPress\Rules\Deprecated\Functions\GetTermsRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(GetTermsRector::class);
};
