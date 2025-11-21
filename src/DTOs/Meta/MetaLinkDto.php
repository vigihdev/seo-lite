<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\Meta;

use Vigihdev\WpSeoLite\Contracts\Meta\MetaLinkInterface;

final class MetaLinkDto implements MetaLinkInterface
{
    public function __construct(
        private readonly string $rel,
        private readonly string $href,
        private readonly string $type = ''
    ) {}

    public function getRel(): string
    {
        return $this->rel;
    }

    public function getHref(): string
    {
        return $this->href;
    }

    public function getType(): string
    {
        return $this->type;
    }
}
