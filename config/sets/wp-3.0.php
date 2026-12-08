<?php

use Fsylum\RectorWordPress\Rules\FuncCall\ParameterAdderRector;
use Fsylum\RectorWordPress\Rules\FuncCall\ParameterPrependerRector;
use Fsylum\RectorWordPress\Rules\FuncCall\ReturnFirstArgumentRector;
use Fsylum\RectorWordPress\ValueObject\FunctionParameterAdder;
use Fsylum\RectorWordPress\ValueObject\FunctionParameterPrepender;
use Fsylum\RectorWordPress\Rules\FuncCall\ArgumentValueReplacerRector;
use Fsylum\RectorWordPress\ValueObject\FunctionArgumentValueReplacement;
use Fsylum\RectorWordPress\Rules\FuncCall\RenameFunctionWithArgumentsRector;
use Fsylum\RectorWordPress\ValueObject\FunctionRenameWithArguments;
use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(ArgumentValueReplacerRector::class, [
        new FunctionArgumentValueReplacement('add_action', 0, 'edit_category_form_fields', 'category_edit_form_fields'),
        new FunctionArgumentValueReplacement('add_action', 0, 'edit_category_form_pre', 'category_pre_edit_form'),
        new FunctionArgumentValueReplacement('add_action', 0, 'edit_link_category_form_fields', 'link_category_edit_form_fields'),
        new FunctionArgumentValueReplacement('add_action', 0, 'edit_link_category_form_pre', 'link_category_pre_edit_form'),
        new FunctionArgumentValueReplacement('add_settings_field', 3, 'misc', 'general'),
        new FunctionArgumentValueReplacement('add_settings_section', 3, 'misc', 'general'),
        new FunctionArgumentValueReplacement('has_action', 0, 'edit_category_form_fields', 'category_edit_form_fields'),
        new FunctionArgumentValueReplacement('has_action', 0, 'edit_category_form_pre', 'category_pre_edit_form'),
        new FunctionArgumentValueReplacement('has_action', 0, 'edit_link_category_form_fields', 'link_category_edit_form_fields'),
        new FunctionArgumentValueReplacement('has_action', 0, 'edit_link_category_form_pre', 'link_category_pre_edit_form'),
        new FunctionArgumentValueReplacement('register_setting', 0, 'misc', 'general'),
        new FunctionArgumentValueReplacement('remove_action', 0, 'edit_category_form_fields', 'category_edit_form_fields'),
        new FunctionArgumentValueReplacement('remove_action', 0, 'edit_category_form_pre', 'category_pre_edit_form'),
        new FunctionArgumentValueReplacement('remove_action', 0, 'edit_link_category_form_fields', 'link_category_edit_form_fields'),
        new FunctionArgumentValueReplacement('remove_action', 0, 'edit_link_category_form_pre', 'link_category_pre_edit_form'),
        new FunctionArgumentValueReplacement('unregister_setting', 0, 'misc', 'general'),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallArgRector::class, [
        new RemoveFuncCallArg('get_blog_list', 2),
        new RemoveFuncCallArg('get_user_option', 2),
        new RemoveFuncCallArg('is_email', 1),
        new RemoveFuncCallArg('newblog_notify_siteadmin', 1),
        new RemoveFuncCallArg('redirect_this_site', 0),
        new RemoveFuncCallArg('update_posts_count', 0),
        new RemoveFuncCallArg('update_user_status', 3),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallRector::class, [
        'clear_global_post_cache',
        'codepress_footer_js',
        'codepress_get_lang',
        'deactivate_sitewide_plugin',
        'use_codepress',
        'wpmu_menu',
    ]);

    $rectorConfig->ruleWithConfiguration(ParameterAdderRector::class, [
        new FunctionParameterAdder('generate_random_password', 0, 8),
        new FunctionParameterAdder('wp_shrink_dimensions', 2, 128),
        new FunctionParameterAdder('wp_shrink_dimensions', 3, 96),
    ]);

    $rectorConfig->ruleWithConfiguration(ParameterPrependerRector::class, [
        new FunctionParameterPrepender('get_user_details', 'login'),
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionWithArgumentsRector::class, [
        new FunctionRenameWithArguments('automatic_feed_links', 'add_theme_support', ['automatic-feed-links'], argumentCount: 0),
        new FunctionRenameWithArguments('get_profile', 'get_the_author_meta', [], argumentCount: 1),
        new FunctionRenameWithArguments('is_site_admin', 'is_super_admin', [], argumentCount: 0),
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionRector::class, [
        'activate_sitewide_plugin'     => '__return_false',
        'add_option_update_handler'    => 'register_setting',
        'clean_url'                    => 'esc_url',
        'generate_random_password'     => 'wp_generate_password',
        'get_alloptions'               => 'wp_load_alloptions',
        'get_user_details'             => 'get_user_by',
        'get_usernumposts'             => 'count_user_posts',
        'gzip_compression'             => '__return_false',
        'is_main_blog'                 => 'is_main_site',
        'is_taxonomy'                  => 'taxonomy_exists',
        'is_term'                      => 'term_exists',
        'is_wpmu_sitewide_plugin'      => 'is_network_only_plugin',
        'remove_option_update_handler' => 'unregister_setting',
        'set_current_user'             => 'wp_set_current_user',
        'validate_email'               => 'is_email',
        'wp_get_cookie_login'          => '__return_false',
        'wp_shrink_dimensions'         => 'wp_constrain_dimensions',
    ]);

    $rectorConfig->ruleWithConfiguration(ReturnFirstArgumentRector::class, [
        'mu_options',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * ACTIONS
     * - add_category_form_pre
     * - add_link_category_form_pre
     * - add_tag_form
     * - add_tag_form_pre
     * - edit_category_form
     * - edit_link_category_form
     * - edit_tag_form
     * - edit_tag_form_fields
     * - edit_tag_form_pre
     *
     * ARGUMENTS
     * - get_categories:1 ('type' => 'link')
     * - get_delete_post_link:2
     * - get_last_updated:1
     * - wp_clear_scheduled_hook:2 (arguments not passed as an array)
     * - wp_dropdown_categories:1 ('type' => 'link')
     *
     * CONSTANTS
     * - VHOST (use the boolean SUBDOMAIN_INSTALL)
     *
     * FILES
     * - wp-includes/class-snoopy.php
     * - wp-includes/rss.php
     * - wp-includes/theme-compat/comments.php (theme without comments.php)
     * - wp-includes/theme-compat/footer.php (theme without footer.php)
     * - wp-includes/theme-compat/header.php (theme without header.php)
     * - wp-includes/theme-compat/sidebar.php (theme without sidebar.php)
     *
     * FILTERS
     * - signup_create_blog_meta (add_signup_meta also fires on user and first-site signups)
     *
     * FUNCTIONS
     * - automatic_feed_links (with an argument)
     * - delete_usermeta
     * - funky_javascript_callback
     * - funky_javascript_fix
     * - get_blog_list
     * - get_most_active_blogs
     * - get_profile (with a user)
     * - get_usermeta
     * - graceful_fail
     * - install_blog_defaults
     * - is_site_admin (with a user)
     * - update_usermeta
     * - wp_dropdown_cats
     * - wpmu_checkAvailableSpace
     *
     * HEADERS
     * - Site Wide Only (plugin header; use Network)
     */
};
