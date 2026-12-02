<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\StmtsAwareInterface\SafeDeclareStrictTypesRector;
use Rector\ValueObject\PhpVersion;

return RectorConfig::configure()
    ->withImportNames()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        naming: true
    )
    // added to the codeQuality set in Rector 2.9; adopting strict types is a separate change
    ->withSkip([SafeDeclareStrictTypesRector::class])
    ->withPhpVersion(PhpVersion::PHP_82);
