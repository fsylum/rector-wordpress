<?php

namespace Fsylum\RectorWordPress\Rules\FuncCall;

use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node;
use PhpParser\Node\Arg;
use Fsylum\RectorWordPress\ValueObject\FunctionParameterPrepender;
use PhpParser\BuilderHelpers;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

final class ParameterPrependerRector extends AbstractRector implements ConfigurableRectorInterface
{
    private const PREPENDED = 'fsylum_parameter_prepended';

    /**
     * @var array<FunctionParameterPrepender>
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
        // Rector >= 2.8 re-runs rules until a fixed point; prepend only once per call
        if ($node->getAttribute(self::PREPENDED) === true) {
            return null;
        }

        $hasChanged = false;

        foreach ($this->configuration as $config) {
            if (!$this->isName($node->name, $config->getFunction())) {
                continue;
            }

            /** @phpstan-ignore argument.type */
            $arg = new Arg(BuilderHelpers::normalizeValue($config->getValue()));

            $args = $node->args;

            array_unshift($args, $arg);

            $node->args = $args;
            $hasChanged = true;
        }

        if (!$hasChanged) {
            return null;
        }

        $node->setAttribute(self::PREPENDED, true);

        return $node;
    }

    /**
     * @param array<mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        // @phpstan-ignore argument.type
        Assert::allIsAOf($configuration, FunctionParameterPrepender::class);

        // @var array<FunctionParameterPrepender> $configuration
        $this->configuration = $configuration;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Prepend additional parameter to the start of the function call',
            [
                new ConfiguredCodeSample(
                    'someMethod("bar',
                    'someMethod("foo", "bar);',
                    [new FunctionParameterPrepender('someMethod', 'foo')]
                ),
            ]
        );
    }
}
