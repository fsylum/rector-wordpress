<?php

namespace Fsylum\RectorWordPress\ValueObject;

final readonly class FunctionRenameAndWrap
{
    public function __construct(
        private string $oldFunction,
        private string $newFunction,
        private string $wrapperFunction
    ) {}

    public function getOldFunction(): string
    {
        return $this->oldFunction;
    }

    public function getNewFunction(): string
    {
        return $this->newFunction;
    }

    public function getWrapperFunction(): string
    {
        return $this->wrapperFunction;
    }
}
