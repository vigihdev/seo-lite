<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\BrandInterface;

final class BrandDto implements BrandInterface
{
    public function __construct(
        private readonly string $name,
        private readonly string $type = 'Brand'
    ) {}

    public function getType(): string
    {
        return $this->type;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
