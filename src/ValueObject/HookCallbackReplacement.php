<?php

namespace Fsylum\RectorWordPress\ValueObject;

final readonly class HookCallbackReplacement
{
    public function __construct(
        private string $hook,
        private string $callback,
        private HookType $newHookType,
        private string $newHook,
        private string $newCallback,
        private int $newPriority = 10
    ) {}

    public function getHook(): string
    {
        return $this->hook;
    }

    public function getCallback(): string
    {
        return $this->callback;
    }

    public function getNewHookType(): HookType
    {
        return $this->newHookType;
    }

    public function getNewHook(): string
    {
        return $this->newHook;
    }

    public function getNewCallback(): string
    {
        return $this->newCallback;
    }

    public function getNewPriority(): int
    {
        return $this->newPriority;
    }
}
