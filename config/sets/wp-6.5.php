<?php

use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallArgRector::class, [
        new RemoveFuncCallArg('inject_ignored_hooked_blocks_metadata_attributes', 1),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallRector::class, [
        'block_core_file_ensure_interactivity_dependency',
        'block_core_image_ensure_interactivity_dependency',
        'block_core_query_ensure_interactivity_dependency',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * METHODS
     * - Custom_Image_Header::create_attachment_object (replacement drops ID and copies the parent's title, caption and alt text)
     * - Gettext_Translations::parenthesize_plural_exression
     * - WP_Site_Icon::create_attachment_object (replacement drops ID and copies the parent's title, caption and alt text)
     */
};
