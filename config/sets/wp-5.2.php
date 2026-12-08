<?php

use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    /*
     * TODO: these are not handled currently
     *
     * FILTERS
     * - login_headertitle (login_headertext receives the default text; an empty return no longer falls back to it)
     */
};
