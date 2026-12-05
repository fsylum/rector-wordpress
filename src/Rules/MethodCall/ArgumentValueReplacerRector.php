<?php

namespace Fsylum\RectorWordPress\Rules\MethodCall;

use Fsylum\RectorWordPress\NodeAnalyzer\WordPressMethodCallMatcher;
use Fsylum\RectorWordPress\NodeManipulator\ArgumentValueReplacer;
use Fsylum\RectorWordPress\ValueObject\MethodArgumentValueReplacement;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

/**
 * Replaces Rector's ReplaceArgumentDefaultValueRector, deprecated in Rector 2.8 and removed in 2.9.
 */
final class ArgumentValueReplacerRector extends AbstractRector implements ConfigurableRectorInterface
{
    /**
     * @var array<MethodArgumentValueReplacement>
     */
    private array $configuration = [];

    public function __construct(
        private readonly ArgumentValueReplacer $argumentValueReplacer,
        private readonly WordPressMethodCallMatcher $wordPressMethodCallMatcher
    ) {}

    public function getNodeTypes(): array
    {
        return [MethodCall::class];
    }

    /**
     * @param MethodCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node->isFirstClassCallable()) {
            return null;
        }

        $hasChanged = false;

        foreach ($this->configuration as $config) {
            if (!$this->isName($node->name, $config->getMethod())) {
                continue;
            }

            if (!$this->wordPressMethodCallMatcher->isCallToMethodOf($node, $config->getObjectType()->getClassName())) {
                continue;
            }

            if ($this->argumentValueReplacer->replace($node, $config->getPosition(), $config->getValueBefore(), $config->getValueAfter())) {
                $hasChanged = true;
            }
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
        Assert::allIsAOf($configuration, MethodArgumentValueReplacement::class);

        // @var array<MethodArgumentValueReplacement> $configuration
        $this->configuration = $configuration;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Replace a string argument value at the given position of the method call. A value of "{name}" matches any whole number and is substituted into the new value.',
            [
                new ConfiguredCodeSample(
                    '$user->has_cap(10);',
                    "\$user->has_cap('level_10');",
                    [new MethodArgumentValueReplacement('WP_User', 'has_cap', 0, '{level}', 'level_{level}')]
                ),
            ]
        );
    }
}
