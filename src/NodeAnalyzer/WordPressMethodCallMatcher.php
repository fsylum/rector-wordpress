<?php

namespace Fsylum\RectorWordPress\NodeAnalyzer;

use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Type\ObjectType;
use Rector\NodeTypeResolver\NodeTypeResolver;
use Rector\Reflection\ReflectionResolver;

final readonly class WordPressMethodCallMatcher
{
    public function __construct(
        private NodeTypeResolver $nodeTypeResolver,
        private ReflectionResolver $reflectionResolver
    ) {}

    /**
     * True when the call is made on $class or a subclass, and runs the method $class provides rather than an
     * override declared further down the hierarchy.
     */
    public function isCallToMethodOf(MethodCall|StaticCall $call, string $class): bool
    {
        $caller = $call instanceof MethodCall ? $call->var : $call->class;

        if (!$this->nodeTypeResolver->isObjectType($caller, new ObjectType($class))) {
            return false;
        }

        $methodReflection = $call instanceof MethodCall
            ? $this->reflectionResolver->resolveMethodReflectionFromMethodCall($call)
            : $this->reflectionResolver->resolveMethodReflectionFromStaticCall($call);

        if (!$methodReflection instanceof MethodReflection) {
            return true;
        }

        return !$methodReflection->getDeclaringClass()->isSubclassOf($class);
    }
}
