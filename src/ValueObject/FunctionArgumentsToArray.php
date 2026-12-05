<?php

namespace Fsylum\RectorWordPress\ValueObject;

final readonly class FunctionArgumentsToArray
{
    /**
     * @param array<string>        $parameters       Old function parameter names, in order; they become the array keys
     * @param array<string, mixed> $defaults         Old defaults that differ from the new function's, always passed when the caller omits them
     * @param array<string>        $unusedKeys       Keys the new function does not read, dropped from the array
     * @param array<mixed>         $leadingArguments Fixed arguments passed to the new function before the array
     */
    public function __construct(
        private string $oldFunction,
        private string $newFunction,
        private array $parameters,
        private array $defaults = [],
        private array $unusedKeys = [],
        private array $leadingArguments = []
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
     * @return array<string>
     */
    public function getParameters(): array
    {
        return $this->parameters;
    }

    /**
     * @return array<string, mixed>
     */
    public function getDefaults(): array
    {
        return $this->defaults;
    }

    /**
     * @return array<string>
     */
    public function getUnusedKeys(): array
    {
        return $this->unusedKeys;
    }

    /**
     * @return array<mixed>
     */
    public function getLeadingArguments(): array
    {
        return $this->leadingArguments;
    }
}
