<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\Meta;

use Vigihdev\WpSeoLite\Contracts\Meta\MetaTagInterface;

final class MetaTagDto implements MetaTagInterface
{
    public function __construct(
        private readonly string $name,
        private readonly string $content,
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getContent(): string
    {
        return $this->content;
    }
}
