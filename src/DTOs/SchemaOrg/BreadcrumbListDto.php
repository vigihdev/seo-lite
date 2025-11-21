<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\BreadcrumbListInterface;

final class BreadcrumbListDto implements BreadcrumbListInterface
{
    public function __construct(
        private readonly int $position,
        private readonly string $name,
        private readonly string $item
    ) {}

    public function getPosition(): int
    {
        return $this->position;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getItem(): string
    {
        return $this->item;
    }
}
