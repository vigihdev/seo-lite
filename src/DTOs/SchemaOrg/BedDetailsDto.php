<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\BedDetailsInterface;

final class BedDetailsDto implements BedDetailsInterface
{
    public function __construct(
        private readonly int $numberOfBeds,
        private readonly string $typeOfBed,
        private readonly string $type = 'BedDetails'
    ) {}

    public function getType(): string
    {
        return $this->type;
    }

    public function getNumberOfBeds(): int
    {
        return $this->numberOfBeds;
    }

    public function getTypeOfBed(): string
    {
        return $this->typeOfBed;
    }
}
