<?php

namespace Fsylum\RectorWordPress\Rules\MethodCall;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Reflection\ClassReflection;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\PHPStan\ScopeFetcher;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

final class ParentConstructorCallRector extends AbstractRector implements ConfigurableRectorInterface
{
    /**
     * @var array<string>
     */
    private array $configuration = [];

    public function getNodeTypes(): array
    {
        return [MethodCall::class, StaticCall::class];
    }

    /**
     * @param MethodCall|StaticCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node->isFirstClassCallable() || !$this->isCalledOnSelf($node)) {
            return null;
        }

        $classReflection = ScopeFetcher::fetch($node)->getClassReflection();

        if (!$classReflection instanceof ClassReflection) {
            return null;
        }

        foreach ($this->configuration as $class) {
            if (!$this->isName($node->name, $class) || !$classReflection->isSubclassOf($class)) {
                continue;
            }

            $constructorOwner = $classReflection->getParentClass()?->getName() === $class ? 'parent' : $class;

            return new StaticCall(new Name($constructorOwner), new Identifier('__construct'), $node->args);
        }

        return null;
    }

    /**
     * @param array<mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        Assert::allString($configuration);

        /** @var array<string> $configuration */
        $this->configuration = $configuration;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Replace a call to the PHP 4 style constructor of an ancestor class with a call to its __construct()',
            [
                new ConfiguredCodeSample(
                    <<<'CODE_SAMPLE'
                        class My_Widget extends WP_Widget
                        {
                            public function __construct()
                            {
                                $this->WP_Widget('my_widget', 'My Widget');
                            }
                        }
                        CODE_SAMPLE,
                    <<<'CODE_SAMPLE'
                        class My_Widget extends WP_Widget
                        {
                            public function __construct()
                            {
                                parent::__construct('my_widget', 'My Widget');
                            }
                        }
                        CODE_SAMPLE,
                    ['WP_Widget']
                ),
            ]
        );
    }

    private function isCalledOnSelf(MethodCall|StaticCall $node): bool
    {
        if ($node instanceof MethodCall) {
            return $node->var instanceof Variable && $this->isName($node->var, 'this');
        }

        return $node->class instanceof Name && $this->isName($node->class, 'parent');
    }
}
