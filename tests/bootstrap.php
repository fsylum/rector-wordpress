<?php

use Composer\InstalledVersions;

require __DIR__ . '/../vendor/autoload.php';

// Rector's test harness loads autoload paths too late for some fixtures, so WordPress classes are declared up front.
require InstalledVersions::getInstallPath('php-stubs/wordpress-stubs') . '/wordpress-stubs.php';
