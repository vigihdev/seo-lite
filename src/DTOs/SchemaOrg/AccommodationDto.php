<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\AccommodationInterface;
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\QuantitativeValueInterface;

final class AccommodationDto implements AccommodationInterface
{
    /**
     * @param BedDetailsDto[] $bed
     * @param LocationFeatureSpecificationDto[] $amenityFeature
     */
    public function __construct(
        private readonly string $additionalType,
        private readonly array $bed,
        private readonly QuantitativeValueInterface $occupancy,
        private readonly array $amenityFeature,
        private readonly QuantitativeValueInterface $floorSize,
        private readonly int $numberOfBathroomsTotal,
        private readonly int $numberOfBedrooms,
        private readonly int $numberOfRooms,
        private readonly string $type = 'Accommodation'
    ) {}

    public function getType(): string
    {
        return $this->type;
    }

    public function getAdditionalType(): string
    {
        return $this->additionalType;
    }

    public function getBed(): array
    {
        return $this->bed;
    }

    public function getOccupancy(): QuantitativeValueInterface
    {
        return $this->occupancy;
    }

    public function getAmenityFeature(): array
    {
        return $this->amenityFeature;
    }

    public function getFloorSize(): QuantitativeValueInterface
    {
        return $this->floorSize;
    }

    public function getNumberOfBathroomsTotal(): int
    {
        return $this->numberOfBathroomsTotal;
    }

    public function getNumberOfBedrooms(): int
    {
        return $this->numberOfBedrooms;
    }

    public function getNumberOfRooms(): int
    {
        return $this->numberOfRooms;
    }
}
