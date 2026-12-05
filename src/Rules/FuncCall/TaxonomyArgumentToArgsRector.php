<?php

namespace Fsylum\RectorWordPress\Rules\FuncCall;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Scalar\String_;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

final class TaxonomyArgumentToArgsRector extends AbstractRector implements ConfigurableRectorInterface
{
    /**
     * @var array<string>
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
        if (!$this->isNames($node, $this->configuration) || $node->isFirstClassCallable()) {
            return null;
        }

        $args = $node->getArgs();

        if ($args === [] || count($args) > 2 || !$this->arePlainPositional($args)) {
            return null;
        }

        $taxonomy = $args[0]->value;

        if (!$taxonomy instanceof String_ && !$this->isListOfTaxonomies($taxonomy)) {
            return null;
        }

        $queryArgs = $args[1]->value ?? new Array_;

        if (!$queryArgs instanceof Array_ || !$this->hasOnlyStringKeysOtherThanTaxonomy($queryArgs)) {
            return null;
        }

        $node->args = [new Arg(new Array_([
            new ArrayItem($taxonomy, new String_('taxonomy')),
            ...$queryArgs->items,
        ]))];

        return $node;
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
            'Move the taxonomy passed as the first argument into the arguments array, for functions such as get_terms()',
            [
                new ConfiguredCodeSample(
                    "get_terms('category', ['hide_empty' => false]);",
                    "get_terms(['taxonomy' => 'category', 'hide_empty' => false]);",
                    ['get_terms']
                ),
            ]
        );
    }

    /**
     * @param array<Arg> $args
     */
    private function arePlainPositional(array $args): bool
    {
        foreach ($args as $arg) {
            if ($arg->unpack || $arg->name !== null) {
                return false;
            }
        }

        return true;
    }

    private function isListOfTaxonomies(Expr $expr): bool
    {
        if (!$expr instanceof Array_) {
            return false;
        }

        foreach ($expr->items as $item) {
            if ($item->key !== null || $item->unpack) {
                return false;
            }
        }

        return true;
    }

    private function hasOnlyStringKeysOtherThanTaxonomy(Array_ $array): bool
    {
        foreach ($array->items as $item) {
            if ($item->unpack || !$item->key instanceof String_ || $item->key->value === 'taxonomy') {
                return false;
            }
        }

        return true;
    }
}
