<?php

namespace Fsylum\RectorWordPress\ValueObject;

enum HookType: string
{
    case Action = 'action';
    case Filter = 'filter';
}
