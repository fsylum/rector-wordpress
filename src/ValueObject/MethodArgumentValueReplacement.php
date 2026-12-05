<?php

namespace Fsylum\RectorWordPress\ValueObject;

use PHPStan\Type\ObjectType;

final readonly class MethodArgumentValueReplacement
{
    public function __construct(private string $class, private string $method, private int $position, private string $valueBefore, private string $valueAfter) {}

    public function getObjectType(): ObjectType
    {
        return new ObjectType($this->class);
    }

    public function getMethod(): string
    {
        return $this->method;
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
