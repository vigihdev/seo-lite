<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\LocationFeatureSpecificationInterface;

final class LocationFeatureSpecificationDto implements LocationFeatureSpecificationInterface
{
    public function __construct(
        private readonly string $name,
        private readonly bool $value,
        private readonly string $type = 'LocationFeatureSpecification'
    ) {}

    public function getType(): string
    {
        return $this->type;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getValue(): bool
    {
        return $this->value;
    }
}
