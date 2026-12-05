<?php

namespace Fsylum\RectorWordPress\Rules\FuncCall;

use Fsylum\RectorWordPress\ValueObject\FunctionRenameWithArguments;
use PhpParser\BuilderHelpers;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

final class RenameFunctionWithArgumentsRector extends AbstractRector implements ConfigurableRectorInterface
{
    /**
     * @var array<FunctionRenameWithArguments>
     */
    private array $configuration = [];

    public function getNodeTypes(): array
    {
        return [FuncCall::class];
    }

    /**
     * @param FuncCall $node
     */
    public function refactor(Node $node): ?Node
    {
        foreach ($this->configuration as $config) {
            if (!$this->isName($node->name, $config->getOldFunction())) {
                continue;
            }

            if (!$this->hasArgumentCount($node, $config->getArgumentCount())) {
                continue;
            }

            $node->name = new Name($config->getNewFunction());

            foreach ($config->getArguments() as $value) {
                /** @phpstan-ignore argument.type */
                $node->args[] = new Arg(BuilderHelpers::normalizeValue($value));
            }

            return $node;
        }

        return null;
    }

    private function hasArgumentCount(FuncCall $funcCall, ?int $argumentCount): bool
    {
        if ($argumentCount === null) {
            return true;
        }

        if ($funcCall->isFirstClassCallable()) {
            return false;
        }

        foreach ($funcCall->getArgs() as $arg) {
            if ($arg->unpack) {
                return false;
            }
        }

        return count($funcCall->getArgs()) === $argumentCount;
    }

    /**
     * @param array<mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        // @phpstan-ignore argument.type
        Assert::allIsAOf($configuration, FunctionRenameWithArguments::class);

        // @var array<FunctionRenameWithArguments> $configuration
        $this->configuration = $configuration;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Rename a function call and append additional arguments to it, optionally only when it has a given number of arguments',
            [
                new ConfiguredCodeSample(
                    'block_core_navigation_block_contains_core_navigation($block);',
                    "block_core_navigation_block_tree_has_block_type(\$block, 'core/navigation');",
                    [new FunctionRenameWithArguments(
                        'block_core_navigation_block_contains_core_navigation',
                        'block_core_navigation_block_tree_has_block_type',
                        ['core/navigation']
                    )]
                ),
                new ConfiguredCodeSample(
                    'automatic_feed_links();',
                    "add_theme_support('automatic-feed-links');",
                    [new FunctionRenameWithArguments('automatic_feed_links', 'add_theme_support', ['automatic-feed-links'], argumentCount: 0)]
                ),
            ]
        );
    }
}
