<?php

namespace Fsylum\RectorWordPress\Rules\FuncCall;

use Fsylum\RectorWordPress\ValueObject\HookCallbackReplacement;
use Fsylum\RectorWordPress\ValueObject\HookType;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\Int_;
use PhpParser\Node\Scalar\String_;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;
use Webmozart\Assert\Assert;

final class HookCallbackReplacerRector extends AbstractRector implements ConfigurableRectorInterface
{
    private const HOOK_FUNCTIONS = [
        'add_action'    => 'add',
        'add_filter'    => 'add',
        'remove_action' => 'remove',
        'remove_filter' => 'remove',
        'has_action'    => 'has',
        'has_filter'    => 'has',
    ];

    /**
     * @var array<HookCallbackReplacement>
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
        $functionName = $this->getName($node);

        if ($functionName === null || !isset(self::HOOK_FUNCTIONS[$functionName]) || $node->isFirstClassCallable()) {
            return null;
        }

        $args = $node->getArgs();

        if (count($args) < 2 || !$this->arePlainPositional($args)) {
            return null;
        }

        $hook     = $args[0]->value;
        $callback = $args[1]->value;

        if (!$hook instanceof String_ || !$callback instanceof String_) {
            return null;
        }

        foreach ($this->configuration as $config) {
            if ($hook->value !== $config->getHook() || $callback->value !== $config->getCallback()) {
                continue;
            }

            $verb = self::HOOK_FUNCTIONS[$functionName];

            $node->name = new Name($verb . '_' . $config->getNewHookType()->value);
            $node->args = [new Arg(new String_($config->getNewHook())), new Arg(new String_($config->getNewCallback()))];

            if ($this->passesPriority($verb, $args, $config)) {
                $node->args[] = new Arg(new Int_($config->getNewPriority()));
            }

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
        Assert::allIsAOf($configuration, HookCallbackReplacement::class);

        // @var array<HookCallbackReplacement> $configuration
        $this->configuration = $configuration;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Replace a callback on a hook with the callback that replaces it on another hook, in calls that add, remove or check it',
            [
                new ConfiguredCodeSample(
                    "remove_action('wp_head', 'noindex', 1);",
                    "remove_filter('wp_robots', 'wp_robots_noindex');",
                    [new HookCallbackReplacement('wp_head', 'noindex', HookType::Filter, 'wp_robots', 'wp_robots_noindex')]
                ),
            ]
        );
    }

    /**
     * has_action() and has_filter() return whether the callback is hooked at all unless asked about a priority.
     *
     * @param array<Arg> $args
     */
    private function passesPriority(string $verb, array $args, HookCallbackReplacement $config): bool
    {
        if ($verb === 'has') {
            return isset($args[2]);
        }

        return $config->getNewPriority() !== 10;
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
}
