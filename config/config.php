<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use Fsylum\RectorWordPress\Rules\FuncCall\ParameterAdderRector;
use Fsylum\RectorWordPress\Rules\MethodCall\ParameterAdderRector as MethodParameterAdderRector;
use Fsylum\RectorWordPress\Rules\FuncCall\ParameterPrependerRector;
use Fsylum\RectorWordPress\Rules\FuncCall\RenameFunctionWithArgumentsRector;
use Fsylum\RectorWordPress\ValueObject\FunctionParameterAdder;
use Fsylum\RectorWordPress\ValueObject\FunctionParameterPrepender;
use Fsylum\RectorWordPress\ValueObject\FunctionRenameWithArguments;
use Fsylum\RectorWordPress\ValueObject\MethodParameterAdder;
use Rector\Config\RectorConfig;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\ValueObject\MethodCallRename;

return static function (RectorConfig $rectorConfig): void {
    // WordPress classes are not part of the analysed project, so without these stubs rules that match on a class
    // skip calls made through subclasses, such as $this->add_tab() in a WP_Customize_Image_Control child.
    // RectorConfig::autoloadPaths() replaces the list, which would drop paths the user's config set before its sets
    SimpleParameterProvider::addParameter(Option::AUTOLOAD_PATHS, [
        InstalledVersions::getInstallPath('php-stubs/wordpress-stubs') . '/wordpress-stubs.php',
    ]);

    /*
     * A bit hackish solution to make sure these specific Rector rules are inserted into the
     * sets from the get-go.
     *
     * Without this, certain rules cannot be applied correctly since Rector is processing files rule by rule.
     * For example in WordPressSetList::WP_1_2 we use `RenameFunctionRector` and in WordPressSetList::WP_3_4 we use
     * both `ParameterAdderRector` and `RenameFunctionRector` together.
     *
     * Since `RenameFunctionRector` is parsed earlier, it will rename the all the configured functions and
     * `ParameterAdderRector` will receive nodes with functions already renamed, so it can never be run successfully.
     */
    $rectorConfig->ruleWithConfiguration(MethodParameterAdderRector::class, [
        new MethodParameterAdder('_imaginary_class', '_imaginary_method_that_should_not_exists', 0, 'foo'),
    ]);

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallArgRector::class, [
        new RemoveFuncCallArg('_imaginary_function_that_should_not_exists', 0),
    ]);

    $rectorConfig->ruleWithConfiguration(ParameterAdderRector::class, [
        new FunctionParameterAdder('_imaginary_function_that_should_not_exists', 0, 'foo'),
    ]);

    $rectorConfig->ruleWithConfiguration(ParameterPrependerRector::class, [
        new FunctionParameterPrepender('_imaginary_function_that_should_not_exists', 'foo'),
    ]);

    $rectorConfig->ruleWithConfiguration(RenameFunctionWithArgumentsRector::class, [
        new FunctionRenameWithArguments('_imaginary_function_that_should_not_exists', '_new_imaginary_function_that_should_not_exists', []),
    ]);

    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename('_imaginary_class', '_old_imaginary_method_that_should_not_exists', '_new_imaginary_method_that_should_not_exists'),
    ]);
};
