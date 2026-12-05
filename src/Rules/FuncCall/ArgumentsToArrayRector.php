<?php

namespace Fsylum\RectorWordPress\Rules\FuncCall;

use Fsylum\RectorWordPress\ValueObject\FunctionArgumentsToArray;
use PhpParser\BuilderHelpers;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\String_;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

final class ArgumentsToArrayRector extends AbstractRector implements ConfigurableRectorInterface
{
    /**
     * @var array<FunctionArgumentsToArray>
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

        foreach ($this->configuration as $config) {
            if (!$this->isName($node->name, $config->getOldFunction())) {
                continue;
            }

            $values = $this->mapArgumentsToParameters($node->getArgs(), $config->getParameters());

            if ($values === null) {
                return null;
            }

            $node->name = new Name($config->getNewFunction());
            $node->args = [
                ...$this->nodeFactory->createArgs($config->getLeadingArguments()),
                new Arg($this->buildArray($values, $config)),
            ];

            return $node;
        }

        return null;
    }

    /**
     * @param array<mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        // @phpstan-ignore argument.type
        Assert::allIsAOf($configuration, FunctionArgumentsToArray::class);

        // @var array<FunctionArgumentsToArray> $configuration
        $this->configuration = $configuration;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Rename a function call and pass its positional arguments as one array keyed by the old parameter names',
            [
                new ConfiguredCodeSample(
                    "get_archives('postbypost', 10);",
                    "wp_get_archives(['type' => 'postbypost', 'limit' => 10]);",
                    [new FunctionArgumentsToArray('get_archives', 'wp_get_archives', ['type', 'limit', 'format', 'before', 'after', 'show_post_count'])]
                ),
            ]
        );
    }

    /**
     * Returns null when the arguments cannot be mapped to parameter names: an unpacked argument, an unknown named
     * argument, or more arguments than parameters.
     *
     * @param array<Arg>    $args
     * @param array<string> $parameters
     *
     * @return null|array<string, Expr>
     */
    private function mapArgumentsToParameters(array $args, array $parameters): ?array
    {
        $values = [];

        foreach ($args as $position => $arg) {
            if ($arg->unpack) {
                return null;
            }

            $name = $arg->name?->toString() ?? $parameters[$position] ?? null;

            if ($name === null || !in_array($name, $parameters, true)) {
                return null;
            }

            $values[$name] = $arg->value;
        }

        return $values;
    }

    /**
     * @param array<string, Expr> $values
     */
    private function buildArray(array $values, FunctionArgumentsToArray $config): Array_
    {
        $items    = [];
        $defaults = $config->getDefaults();

        foreach ($config->getParameters() as $parameter) {
            if (in_array($parameter, $config->getUnusedKeys(), true)) {
                continue;
            }

            if (isset($values[$parameter])) {
                $value = $values[$parameter];
            } elseif (array_key_exists($parameter, $defaults)) {
                /** @phpstan-ignore argument.type */
                $value = BuilderHelpers::normalizeValue($defaults[$parameter]);
            } else {
                continue;
            }

            $items[] = new ArrayItem($value, new String_($parameter));
        }

        return new Array_($items);
    }
}
