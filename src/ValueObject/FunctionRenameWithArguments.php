<?php

namespace Fsylum\RectorWordPress\ValueObject;

final readonly class FunctionRenameWithArguments
{
    /**
     * @param array<mixed> $arguments
     * @param null|int     $argumentCount Only rename calls with exactly this many arguments; null renames every call
     */
    public function __construct(
        private string $oldFunction,
        private string $newFunction,
        private array $arguments,
        private ?int $argumentCount = null
    ) {}

    public function getOldFunction(): string
    {
        return $this->oldFunction;
    }

    public function getNewFunction(): string
    {
        return $this->newFunction;
    }

    /**
     * @return array<mixed>
     */
    public function getArguments(): array
    {
        return $this->arguments;
    }

    public function getArgumentCount(): ?int
    {
        return $this->argumentCount;
    }
}
