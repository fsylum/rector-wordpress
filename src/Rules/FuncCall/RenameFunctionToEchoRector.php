<?php

namespace Fsylum\RectorWordPress\Rules\FuncCall;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Echo_;
use PhpParser\Node\Stmt\Expression;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

final class RenameFunctionToEchoRector extends AbstractRector implements ConfigurableRectorInterface
{
    /**
     * @var array<string, string>
     */
    private array $configuration = [];

    public function getNodeTypes(): array
    {
        return [Expression::class];
    }

    /**
     * @param Expression $node
     */
    public function refactor(Node $node): ?Node
    {
        $call = $node->expr;

        if (!$call instanceof FuncCall || $call->isFirstClassCallable()) {
            return null;
        }

        foreach ($this->configuration as $oldFunction => $newFunction) {
            if (!$this->isName($call->name, $oldFunction)) {
                continue;
            }

            $call->name = new Name($newFunction);

            return new Echo_([$call], ['comments' => $node->getComments()]);
        }

        return null;
    }

    /**
     * @param array<mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        Assert::allString(array_keys($configuration));
        Assert::allString($configuration);

        /** @var array<string, string> $configuration */
        $this->configuration = $configuration;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Rename a function called as a statement and echo the result of the new function',
            [
                new ConfiguredCodeSample(
                    'index_rel_link();',
                    'echo get_index_rel_link();',
                    ['index_rel_link' => 'get_index_rel_link']
                ),
            ]
        );
    }
}
