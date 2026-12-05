<?php

namespace Fsylum\RectorWordPress\NodeManipulator;

use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Scalar\Int_;
use PhpParser\Node\Scalar\String_;
use PHPStan\Reflection\FunctionReflection;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use Rector\Reflection\ReflectionResolver;

final readonly class ArgumentValueReplacer
{
    /**
     * A value of exactly "{name}" matches any whole number, written as an integer or a numeric string.
     */
    private const NUMBER_PLACEHOLDER = '/^\{\w+\}$/';

    public function __construct(private ReflectionResolver $reflectionResolver) {}

    public function replace(FuncCall|MethodCall $call, int $position, string $valueBefore, string $valueAfter): bool
    {
        $arg = $this->findArgAtPosition($call, $position);

        if (!$arg instanceof Arg) {
            return false;
        }

        $newValue = $this->resolveNewValue($arg->value, $valueBefore, $valueAfter);

        if ($newValue === null) {
            return false;
        }

        $arg->value = new String_($newValue);

        return true;
    }

    private function resolveNewValue(Expr $expr, string $valueBefore, string $valueAfter): ?string
    {
        if (preg_match(self::NUMBER_PLACEHOLDER, $valueBefore) !== 1) {
            return $expr instanceof String_ && $expr->value === $valueBefore ? $valueAfter : null;
        }

        $number = match (true) {
            $expr instanceof Int_                                 => (string) $expr->value,
            $expr instanceof String_ && ctype_digit($expr->value) => $expr->value,
            default                                               => null,
        };

        return $number === null ? null : str_replace($valueBefore, $number, $valueAfter);
    }

    private function findArgAtPosition(FuncCall|MethodCall $call, int $position): ?Arg
    {
        $args = $call->getArgs();

        if (isset($args[$position]) && $args[$position]->name === null) {
            return $args[$position];
        }

        $reflection = $this->reflectionResolver->resolveFunctionLikeReflectionFromCall($call);

        if (!$reflection instanceof FunctionReflection && !$reflection instanceof MethodReflection) {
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
}
