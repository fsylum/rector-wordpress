<?php

namespace Fsylum\RectorWordPress\Rules\MethodCall;

use Fsylum\RectorWordPress\NodeAnalyzer\WordPressMethodCallMatcher;
use Fsylum\RectorWordPress\ValueObject\MethodCallToFuncCall;
use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Name;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

/**
 * Replaces Rector's MethodCallToFuncCallRector, deprecated in Rector 2.8 and removed in 2.9.
 */
final class MethodCallToFuncCallRector extends AbstractRector implements ConfigurableRectorInterface
{
    /**
     * @var array<MethodCallToFuncCall>
     */
    private array $configuration = [];

    public function __construct(private readonly WordPressMethodCallMatcher $wordPressMethodCallMatcher) {}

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

        foreach ($this->configuration as $config) {
            if (!$this->isName($node->name, $config->getMethodName())) {
                continue;
            }

            if (!$this->wordPressMethodCallMatcher->isCallToMethodOf($node, $config->getObjectType())) {
                continue;
            }

            return new FuncCall(new Name($config->getFunctionName()), $node->getArgs());
        }

        return null;
    }

    /**
     * @param array<mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        // @phpstan-ignore argument.type
        Assert::allIsAOf($configuration, MethodCallToFuncCall::class);

        // @var array<MethodCallToFuncCall> $configuration
        $this->configuration = $configuration;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Change method call to function call',
            [
                new ConfiguredCodeSample(
                    '$wpdb->escape("foo");',
                    'esc_sql("foo");',
                    [new MethodCallToFuncCall('wpdb', 'escape', 'esc_sql')]
                ),
            ]
        );
    }
}
