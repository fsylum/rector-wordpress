<?php

namespace Fsylum\RectorWordPress\ValueObject;

final readonly class FunctionArgumentValueReplacement
{
    public function __construct(private string $function, private int $position, private string $valueBefore, private string $valueAfter) {}

    public function getFunction(): string
    {
        return $this->function;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function getValueBefore(): string
    {
        return $this->valueBefore;
    }

    public function getValueAfter(): string
    {
        return $this->valueAfter;
    }
}
