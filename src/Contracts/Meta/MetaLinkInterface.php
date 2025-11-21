<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\Meta;

interface MetaLinkInterface
{

    public function getRel(): string;
    public function getHref(): string;
    public function getType(): string;
}
