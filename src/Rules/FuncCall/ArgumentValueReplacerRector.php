<?php

namespace Fsylum\RectorWordPress\Rules\FuncCall;

use Fsylum\RectorWordPress\ValueObject\FunctionArgumentValueReplacement;
use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Scalar\String_;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

/**
 * Replaces Rector's FunctionArgumentDefaultValueReplacerRector, deprecated in Rector 2.8 and removed in 2.9.
 */
final class ArgumentValueReplacerRector extends AbstractRector implements ConfigurableRectorInterface
{
    /**
     * @var array<FunctionArgumentValueReplacement>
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
        if ($node->isFirstClassCallable()) {
            return null;
        }

        $hasChanged = false;
        $args       = $node->getArgs();

        foreach ($this->configuration as $config) {
            if (!$this->isName($node->name, $config->getFunction())) {
                continue;
            }

            $arg = $args[$config->getPosition()] ?? null;

            // named arguments may be reordered, so only positional ones are matched
            if ($arg === null || $arg->name !== null) {
                continue;
            }

            // resolved through the type, so a variable holding the old value is matched too
            $values = $this->getType($arg->value)->getConstantStrings();

            if (count($values) !== 1 || $values[0]->getValue() !== $config->getValueBefore()) {
                continue;
            }

            $arg->value = new String_($config->getValueAfter());
            $hasChanged = true;
        }

        if (!$hasChanged) {
            return null;
        }

        return $node;
    }

    /**
     * @param array<mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        // @phpstan-ignore argument.type
        Assert::allIsAOf($configuration, FunctionArgumentValueReplacement::class);

        // @var array<FunctionArgumentValueReplacement> $configuration
        $this->configuration = $configuration;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Replace a string argument value at the given position of the function call',
            [
                new ConfiguredCodeSample(
                    "add_filter('whitelist_options', 'foo');",
                    "add_filter('allowed_options', 'foo');",
                    [new FunctionArgumentValueReplacement('add_filter', 0, 'whitelist_options', 'allowed_options')]
                ),
            ]
        );
    }
}
