<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\PotentialActionInterface;

final class PotentialActionDto implements PotentialActionInterface
{
    public function __construct(
        private readonly string $target,
        private readonly string $queryInput
    ) {}

    public function getTarget(): string
    {
        return $this->target;
    }

    public function getQueryInput(): string
    {
        return $this->queryInput;
    }
}
