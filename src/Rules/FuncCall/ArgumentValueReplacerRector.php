<?php

namespace Fsylum\RectorWordPress\Rules\FuncCall;

use Fsylum\RectorWordPress\ValueObject\FunctionArgumentValueReplacement;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Scalar\String_;
use PHPStan\Reflection\FunctionReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Rector\Reflection\ReflectionResolver;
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

    public function __construct(private readonly ReflectionResolver $reflectionResolver) {}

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

        foreach ($this->configuration as $config) {
            if (!$this->isName($node->name, $config->getFunction())) {
                continue;
            }

            $arg = $this->findArgAtPosition($node, $config->getPosition());

            if (!$arg?->value instanceof String_ || $arg->value->value !== $config->getValueBefore()) {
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

    private function findArgAtPosition(FuncCall $funcCall, int $position): ?Arg
    {
        $args = $funcCall->getArgs();

        if (isset($args[$position]) && $args[$position]->name === null) {
            return $args[$position];
        }

        $reflection = $this->reflectionResolver->resolveFunctionLikeReflectionFromCall($funcCall);

        if (!$reflection instanceof FunctionReflection) {
            return null;
        }

        $parameter = ParametersAcceptorSelector::combineAcceptors($reflection->getVariants())->getParameters()[$position] ?? null;

        if ($parameter === null) {
            return null;
        }

        foreach ($args as $arg) {
            if ($arg->name?->toString() === $parameter->getName()) {
                return $arg;
            }
        }

        return null;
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
