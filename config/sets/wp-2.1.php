<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentsToArrayRector;
use Fsylum\RectorWordPress\Rules\FuncCall\ParameterAdderRector;
use Fsylum\RectorWordPress\Rules\FuncCall\ReturnFirstArgumentRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentsToArray;
use Fsylum\RectorWordPress\ValueObject\FunctionParameterAdder;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;
use Rector\Renaming\Rector\PropertyFetch\RenamePropertyRector;
use Rector\Renaming\ValueObject\RenameProperty;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallArgRector::class, [
        new RemoveFuncCallArg('get_the_author', 0),
        new RemoveFuncCallArg('the_author_posts_link', 0),
        new RemoveFuncCallArg('get_autotoggle', 0),
        new RemoveFuncCallArg('wp_get_post_cats', 0),
        new RemoveFuncCallArg('wp_set_post_cats', 0),
    ]);

    $rectorConfig->ruleWithConfiguration(ArgumentsToArrayRector::class, [
        new FunctionArgumentsToArray(
            'get_archives',
            'wp_get_archives',
            ['type', 'limit', 'format', 'before', 'after', 'show_post_count']
        ),
        new FunctionArgumentsToArray(
            'link_pages',
            'wp_link_pages',
            ['before', 'after', 'next_or_number', 'nextpagelink', 'previouspagelink', 'pagelink', 'more_file'],
            ['before' => '<br />', 'after' => '<br />', 'nextpagelink' => 'next page', 'previouspagelink' => 'previous page'],
            ['more_file']
        ),
        new FunctionArgumentsToArray(
            'list_authors',
            'wp_list_authors',
            ['optioncount', 'exclude_admin', 'show_fullname', 'hide_empty', 'feed', 'feed_image']
        ),
    ]);

    $rectorConfig->ruleWithConfiguration(ParameterAdderRector::class, [
        new FunctionParameterAdder('get_autotoggle', 0, 0),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallRector::class, [
        'links_popup_script',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        'get_link'         => 'get_bookmark',
        'get_settings'     => 'get_option',
        'wp_get_post_cats' => 'wp_get_post_categories',
        'wp_set_post_cats' => 'wp_set_post_categories',
    ]);

    $rectorConfig->ruleWithConfiguration(RenamePropertyRector::class, [
        new RenameProperty('WP_User', 'id', 'ID'),
    ]);

    $rectorConfig->ruleWithConfiguration(ReturnFirstArgumentRector::class, [
        'get_autotoggle',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * ARGUMENTS
     * - the_author:1
     *
     * FILES
     * - wp-includes/registration-functions.php
     * - wp-includes/rss-functions.php
     *
     * FILTERS
     * - query_string
     *
     * FUNCTIONS
     * - dropdown_cats
     * - get_author_link
     * - get_linkcatname
     * - get_linkobjects
     * - get_linkobjectsbyname
     * - get_linkrating
     * - get_links
     * - get_links_list
     * - get_links_withrating
     * - get_linksbyname
     * - get_linksbyname_withrating
     * - list_cats
     * - tinymce_include (wp_tiny_mce() arrives in 2.7; converted by wp-2.7)
     * - wp_get_links
     * - wp_get_linksbyname
     * - wp_list_cats
     */
};
