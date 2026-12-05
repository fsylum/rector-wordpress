<?php

namespace Fsylum\RectorWordPress\Rules\FuncCall;

use Fsylum\RectorWordPress\ValueObject\FunctionRenameAndWrap;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

final class RenameFunctionAndWrapRector extends AbstractRector implements ConfigurableRectorInterface
{
    /**
     * @var array<FunctionRenameAndWrap>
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

            $node->name = new Name($config->getNewFunction());

            return new FuncCall(new Name($config->getWrapperFunction()), [new Arg($node)]);
        }

        return null;
    }

    /**
     * @param array<mixed> $configuration
     */
    public function configure(array $configuration): void
    {
        // @phpstan-ignore argument.type
        Assert::allIsAOf($configuration, FunctionRenameAndWrap::class);

        // @var array<FunctionRenameAndWrap> $configuration
        $this->configuration = $configuration;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Rename a function call and wrap it in another function call',
            [
                new ConfiguredCodeSample(
                    'echo comments_rss();',
                    'echo esc_url(get_post_comments_feed_link());',
                    [new FunctionRenameAndWrap('comments_rss', 'get_post_comments_feed_link', 'esc_url')]
                ),
            ]
        );
    }
}
