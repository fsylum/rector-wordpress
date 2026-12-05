<?php

use Fsylum\RectorWordPress\Rules\MethodCall\ParameterAdderRector;
use Fsylum\RectorWordPress\ValueObject\MethodParameterAdder;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;
use Fsylum\RectorWordPress\Rules\MethodCall\MethodCallToFuncCallRector;
use Fsylum\RectorWordPress\ValueObject\MethodCallToFuncCall;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(ParameterAdderRector::class, [
        new MethodParameterAdder('Custom_Image_Header', 'create_attachment_object', 2, 'custom-header'),
        new MethodParameterAdder('WP_Site_Icon', 'create_attachment_object', 2, 'site-icon'),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallArgRector::class, [
        new RemoveFuncCallArg('inject_ignored_hooked_blocks_metadata_attributes', 1),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallRector::class, [
        'block_core_file_ensure_interactivity_dependency',
        'block_core_image_ensure_interactivity_dependency',
        'block_core_query_ensure_interactivity_dependency',
    ]);

    $rectorConfig->ruleWithConfiguration(MethodCallToFuncCallRector::class, [
        new MethodCallToFuncCall('Custom_Image_Header', 'create_attachment_object', 'wp_copy_parent_attachment_properties'),
        new MethodCallToFuncCall('WP_Site_Icon', 'create_attachment_object', 'wp_copy_parent_attachment_properties'),
    ]);

    /*
     * TODO: these are not handled currently
     *
     * METHODS
     * - Translations::parenthesize_plural_exression
     */
};
