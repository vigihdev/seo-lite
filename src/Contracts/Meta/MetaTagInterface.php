<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\Meta;

interface MetaTagInterface
{
    public function getName(): string;

    public function getContent(): string;
}
